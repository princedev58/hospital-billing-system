<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Patient;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $bills = Bill::with('patient')
            ->withCount('billDetails')
            ->when($search, function ($query, $search) {
                return $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                })
                ->orWhere('invoice_number', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                return $query->where('payment_status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('bills.index', compact('bills', 'search', 'status'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        return view('bills.create', compact('patients', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {
            $bill = Bill::create([
                'patient_id' => $validated['patient_id'],
                'date' => $validated['date'],
                'invoice_number' => Bill::generateInvoiceNumber(),
                'notes' => $validated['notes'] ?? null,
                'payment_status' => 'unpaid',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($validated['services'] as $item) {
                $service = Service::findOrFail($item['service_id']);
                $total = $service->price * $item['quantity'];
                $totalAmount += $total;

                BillDetail::create([
                    'bill_id' => $bill->id,
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'price' => $service->price,
                    'total' => $total,
                ]);
            }

            $bill->update(['total_amount' => $totalAmount]);

            return redirect()->route('bills.show', $bill)
                ->with('success', 'Bill created successfully.');
        });
    }

    public function show(Bill $bill)
    {
        $bill->load('patient', 'billDetails.service', 'payments');
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $bill->load('billDetails.service');
        $patients = Patient::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        return view('bills.edit', compact('bill', 'patients', 'services'));
    }

    public function update(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated, $bill) {
            $bill->update([
                'patient_id' => $validated['patient_id'],
                'date' => $validated['date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Delete existing details and recreate
            $bill->billDetails()->delete();

            $totalAmount = 0;

            foreach ($validated['services'] as $item) {
                $service = Service::findOrFail($item['service_id']);
                $total = $service->price * $item['quantity'];
                $totalAmount += $total;

                BillDetail::create([
                    'bill_id' => $bill->id,
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'price' => $service->price,
                    'total' => $total,
                ]);
            }

            $bill->update(['total_amount' => $totalAmount]);

            return redirect()->route('bills.show', $bill)
                ->with('success', 'Bill updated successfully.');
        });
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();

        return redirect()->route('bills.index')
            ->with('success', 'Bill deleted successfully.');
    }

    public function print(Bill $bill)
    {
        $bill->load('patient', 'billDetails.service', 'payments');
        return view('bills.print', compact('bill'));
    }

    /**
     * Download bill as PDF.
     */
    public function downloadPdf(Bill $bill)
    {
        $bill->load('patient', 'billDetails.service', 'payments');

        $pdf = Pdf::loadView('bills.pdf', compact('bill'));

        return $pdf->download('invoice-' . $bill->invoice_number . '.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Patient;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BillController extends Controller
{
    public function index(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load bills list: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load bills. Please try again.');
        }
    }

    public function create()
    {
        try {
            $patients = Patient::orderBy('name')->get();
            $services = Service::orderBy('name')->get();
            return view('bills.create', compact('patients', 'services'));
        } catch (Exception $e) {
            Log::error('Failed to load bill creation form: ' . $e->getMessage());
            return redirect()->route('bills.index')->with('error', 'Unable to load the bill creation form. Please try again.');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'date' => 'required|date',
                'notes' => 'nullable|string|max:1000',
                'services' => 'required|array|min:1',
                'services.*.service_id' => 'required|exists:services,id',
                'services.*.quantity' => 'required|integer|min:1',
            ]);

            $result = DB::transaction(function () use ($validated) {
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

                return $bill;
            });

            return redirect()->route('bills.show', $result)
                ->with('success', 'Bill created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create bill: ' . $e->getMessage(), [
                'patient_id' => $request->patient_id,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()
                ->with('error', 'Failed to create bill. Please check the data and try again.')
                ->withInput();
        }
    }

    public function show(Bill $bill)
    {
        try {
            $bill->load('patient', 'billDetails.service', 'payments');
            return view('bills.show', compact('bill'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('bills.index')
                ->with('error', 'The requested bill was not found.');
        } catch (Exception $e) {
            Log::error('Failed to show bill: ' . $e->getMessage());
            return redirect()->route('bills.index')
                ->with('error', 'Unable to load the bill details. Please try again.');
        }
    }

    public function edit(Bill $bill)
    {
        try {
            $bill->load('billDetails.service');
            $patients = Patient::orderBy('name')->get();
            $services = Service::orderBy('name')->get();
            return view('bills.edit', compact('bill', 'patients', 'services'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('bills.index')
                ->with('error', 'The requested bill was not found.');
        } catch (Exception $e) {
            Log::error('Failed to load bill edit form: ' . $e->getMessage());
            return redirect()->route('bills.index')
                ->with('error', 'Unable to load the edit form. Please try again.');
        }
    }

    public function update(Request $request, Bill $bill): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'date' => 'required|date',
                'notes' => 'nullable|string|max:1000',
                'services' => 'required|array|min:1',
                'services.*.service_id' => 'required|exists:services,id',
                'services.*.quantity' => 'required|integer|min:1',
            ]);

            DB::transaction(function () use ($validated, $bill) {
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
            });

            return redirect()->route('bills.show', $bill)
                ->with('success', 'Bill updated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()
                ->with('error', 'One or more services could not be found. They may have been deleted.')
                ->withInput();
        } catch (Exception $e) {
            Log::error('Failed to update bill: ' . $e->getMessage(), [
                'bill_id' => $bill->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()
                ->with('error', 'Failed to update bill. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Bill $bill): RedirectResponse
    {
        try {
            // Ensure relationships are cleanly removed
            $bill->billDetails()->delete();
            $bill->payments()->delete();
            $bill->delete();

            return redirect()->route('bills.index')
                ->with('success', 'Bill deleted successfully.');
        } catch (Exception $e) {
            Log::error('Failed to delete bill: ' . $e->getMessage(), [
                'bill_id' => $bill->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('bills.index')
                ->with('error', 'Failed to delete bill. It may be linked to other records in the system.');
        }
    }

    public function print(Bill $bill)
    {
        try {
            $bill->load('patient', 'billDetails.service', 'payments');
            return view('bills.print', compact('bill'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('bills.index')
                ->with('error', 'The requested bill was not found.');
        } catch (Exception $e) {
            Log::error('Failed to generate print view for bill: ' . $e->getMessage(), [
                'bill_id' => $bill->id,
            ]);
            return redirect()->route('bills.index')
                ->with('error', 'Unable to generate print view. Please try again.');
        }
    }

    /**
     * Download bill as PDF.
     */
    public function downloadPdf(Bill $bill)
    {
        try {
            $bill->load('patient', 'billDetails.service', 'payments');

            $pdf = Pdf::loadView('bills.pdf', compact('bill'));

            return $pdf->download('invoice-' . $bill->invoice_number . '.pdf');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('bills.index')
                ->with('error', 'The requested bill was not found.');
        } catch (Exception $e) {
            Log::error('Failed to generate PDF for bill: ' . $e->getMessage(), [
                'bill_id' => $bill->id,
                'invoice' => $bill->invoice_number,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('bills.index')
                ->with('error', 'Failed to generate PDF. Please try again or contact support.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $payments = Payment::with('bill.patient')
            ->when($search, function ($query, $search) {
                return $query->whereHas('bill.patient', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhere('reference_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments', 'search'));
    }

    public function create()
    {
        // Show unpaid and partially paid bills
        $bills = Bill::with('patient')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->get();

        return view('payments.create', compact('bills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,mobile_money,bank_transfer,insurance,credit_card,cheque',
            'notes' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($validated) {
            $bill = Bill::findOrFail($validated['bill_id']);
            $paidSoFar = $bill->payments()->sum('amount') + $validated['amount'];

            if ($paidSoFar > $bill->total_amount) {
                return back()->withErrors([
                    'amount' => 'Payment amount exceeds the outstanding balance of ' . number_format($bill->total_amount - $bill->payments()->sum('amount'), 2) . ' RWF'
                ])->withInput();
            }

            // Generate atomic reference number using UUID
            $referenceNumber = 'PAY-' . strtoupper(substr(str_replace('-', '', (string)\Illuminate\Support\Str::uuid()), 0, 8));

            Payment::create([
                'bill_id' => $validated['bill_id'],
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'reference_number' => $referenceNumber,
            ]);

            // Update bill payment status
            $totalPaid = $bill->payments()->sum('amount');
            if ($totalPaid >= $bill->total_amount) {
                $bill->update(['payment_status' => 'paid']);
            } else {
                $bill->update(['payment_status' => 'partial']);
            }

            return redirect()->route('payments.index')
                ->with('success', 'Payment recorded successfully.');
        });
    }

    public function show(Payment $payment)
    {
        $payment->load('bill.patient', 'bill.billDetails.service');
        return view('payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        return DB::transaction(function () use ($payment) {
            $bill = $payment->bill;

            $payment->delete();

            // Recalculate bill payment status
            $totalPaid = $bill->payments()->sum('amount');
            if ($totalPaid <= 0) {
                $bill->update(['payment_status' => 'unpaid']);
            } elseif ($totalPaid < $bill->total_amount) {
                $bill->update(['payment_status' => 'partial']);
            } else {
                $bill->update(['payment_status' => 'paid']);
            }

            return redirect()->route('payments.index')
                ->with('success', 'Payment deleted successfully.');
        });
    }
}

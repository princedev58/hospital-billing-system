<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load payments list: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load payments. Please try again.');
        }
    }

    public function create()
    {
        try {
            // Show unpaid and partially paid bills
            $bills = Bill::with('patient')
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->get();

            return view('payments.create', compact('bills'));
        } catch (Exception $e) {
            Log::error('Failed to load payment creation form: ' . $e->getMessage());
            return redirect()->route('payments.index')
                ->with('error', 'Unable to load the payment form. Please try again.');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        try {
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
                    return redirect()->back()
                        ->withErrors([
                            'amount' => 'Payment amount exceeds the outstanding balance of ' . number_format($bill->total_amount - $bill->payments()->sum('amount'), 2) . ' RWF'
                        ])->withInput();
                }

                // Generate atomic reference number using UUID
                $referenceNumber = 'PAY-' . strtoupper(substr(str_replace('-', '', (string) Str::uuid()), 0, 8));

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
        } catch (ModelNotFoundException $e) {
            return redirect()->back()
                ->with('error', 'The selected bill was not found. It may have been deleted.')
                ->withInput();
        } catch (Exception $e) {
            Log::error('Failed to record payment: ' . $e->getMessage(), [
                'bill_id' => $request->bill_id,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()
                ->with('error', 'Failed to record payment. Please try again.')
                ->withInput();
        }
    }

    public function show(Payment $payment)
    {
        try {
            $payment->load('bill.patient', 'bill.billDetails.service');
            return view('payments.show', compact('payment'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('payments.index')
                ->with('error', 'The requested payment was not found.');
        } catch (Exception $e) {
            Log::error('Failed to show payment: ' . $e->getMessage());
            return redirect()->route('payments.index')
                ->with('error', 'Unable to load payment details. Please try again.');
        }
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to delete payment: ' . $e->getMessage(), [
                'payment_id' => $payment->id,
            ]);
            return redirect()->route('payments.index')
                ->with('error', 'Failed to delete payment. Please try again.');
        }
    }
}

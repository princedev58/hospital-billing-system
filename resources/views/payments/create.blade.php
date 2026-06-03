@extends('layouts.app')

@section('page-title', 'Record Payment')
@section('title', 'Record Payment - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bi bi-cash-coin me-2 text-success"></i>Record New Payment</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('payments.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="bill_id" class="form-label">Bill / Invoice <span class="text-danger">*</span></label>
                                <select name="bill_id" id="bill_id" class="form-select @error('bill_id') is-invalid @enderror" required>
                                    <option value="">Select bill...</option>
                                    @foreach($bills as $bill)
                                        <option value="{{ $bill->id }}" {{ old('bill_id', request('bill_id')) == $bill->id ? 'selected' : '' }} data-total="{{ $bill->total_amount }}" data-paid="{{ $bill->paid_amount }}">
                                            INV#{{ $bill->invoice_number }} - {{ $bill->patient->name }} - {{ number_format($bill->total_amount, 0) }} RWF
                                            (Due: {{ number_format($bill->total_amount - $bill->paid_amount, 0) }} RWF)
                                        </option>
                                    @endforeach
                                </select>
                                @error('bill_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="payment_method" class="form-label">Method <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                    <option value="">Select method...</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="insurance" {{ old('payment_method') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                                    <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                    <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="amount" class="form-label">Amount (RWF) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">RWF</span>
                                    <input type="number" step="0.01" min="1" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="1">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="bill-summary" class="d-none p-3 mb-3 bg-light rounded-3">
                            <small class="text-muted d-block mb-2">Bill Summary:</small>
                            <div class="d-flex justify-content-between">
                                <span>Total Bill Amount:</span>
                                <span id="bill-total" class="fw-bold">0 RWF</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Already Paid:</span>
                                <span id="bill-paid" class="fw-bold text-success">0 RWF</span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between">
                                <span>Outstanding Balance:</span>
                                <span id="bill-balance" class="fw-bold text-danger">0 RWF</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle me-1"></i>Record Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('bill_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const summary = document.getElementById('bill-summary');

    if (selected.value) {
        const total = parseFloat(selected.dataset.total) || 0;
        const paid = parseFloat(selected.dataset.paid) || 0;
        const balance = total - paid;

        document.getElementById('bill-total').textContent = total.toLocaleString() + ' RWF';
        document.getElementById('bill-paid').textContent = paid.toLocaleString() + ' RWF';
        document.getElementById('bill-balance').textContent = balance.toLocaleString() + ' RWF';
        summary.classList.remove('d-none');
    } else {
        summary.classList.add('d-none');
    }
});

// Trigger on load if pre-selected
@if(old('bill_id', request('bill_id')))
    document.getElementById('bill_id').dispatchEvent(new Event('change'));
@endif
</script>
@endpush
@endsection

@extends('layouts.app')

@section('page-title', 'Create Bill')
@section('title', 'Create Bill - Hospital Billing System')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const servicesContainer = document.getElementById('services-container');
    const addServiceBtn = document.getElementById('add-service');
    const serviceList = @json($services->map(function($s) { return ['id' => $s->id, 'name' => $s->name, 'price' => $s->price]; }));
    let serviceIndex = {{ old('services') ? count(old('services')) : 0 }};

    function updateRowTotal(row) {
        const select = row.querySelector('.service-select');
        const qty = row.querySelector('.qty-input');
        const total = row.querySelector('.row-total');
        const priceInput = row.querySelector('.service-price');

        const service = serviceList.find(s => s.id == select.value);
        if (service) {
            priceInput.value = service.price;
            const quantity = parseInt(qty.value) || 0;
            total.textContent = (service.price * quantity).toLocaleString() + ' RWF';
        }
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.row-total').forEach(el => {
            const val = el.textContent.replace(/[^0-9]/g, '');
            grandTotal += parseInt(val) || 0;
        });
        document.getElementById('grand-total').textContent = grandTotal.toLocaleString() + ' RWF';
    }

    function addServiceRow(data = null) {
        const row = document.createElement('div');
        row.className = 'service-row border rounded p-3 mb-2 bg-light';
        row.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small">Service</label>
                    <select name="services[${serviceIndex}][service_id]" class="form-select form-select-sm service-select" required>
                        <option value="">Select service...</option>
                        ${serviceList.map(s => `<option value="${s.id}" ${data && data.service_id == s.id ? 'selected' : ''}>${s.name} - ${s.price.toLocaleString()} RWF</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Qty</label>
                    <input type="number" name="services[${serviceIndex}][quantity]" class="form-control form-control-sm qty-input" min="1" value="${data ? data.quantity : 1}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Unit Price</label>
                    <input type="text" class="form-control form-control-sm service-price" readonly value="${data ? data.price : '0'}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Total</label>
                    <div class="fw-bold pt-1 row-total">0 RWF</div>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-service" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;

        row.querySelector('.service-select').addEventListener('change', () => updateRowTotal(row));
        row.querySelector('.qty-input').addEventListener('input', () => updateRowTotal(row));
        row.querySelector('.remove-service').addEventListener('click', () => {
            row.remove();
            updateGrandTotal();
        });

        servicesContainer.appendChild(row);
        serviceIndex++;

        if (data) {
            updateRowTotal(row);
        }
    }

    addServiceBtn.addEventListener('click', () => addServiceRow());

    // Restore old values if validation fails
    @if(old('services'))
        @foreach(old('services') as $oldService)
            addServiceRow({
                service_id: {{ $oldService['service_id'] }},
                quantity: {{ $oldService['quantity'] }},
                price: {{ $services->find($oldService['service_id'])->price ?? 0 }}
            });
        @endforeach
    @else
        // Add first empty row
        addServiceRow();
    @endif
});
</script>
@endpush

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>New Bill</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('bills.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                        <select name="patient_id" id="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">Select patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', request('patient_id')) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->name }} ({{ $patient->phone ?? 'No phone' }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>Services</h6>
                    <button type="button" id="add-service" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Add Service
                    </button>
                </div>

                <div id="services-container">
                    <!-- Service rows added by JS -->
                </div>

                @error('services')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-between align-items-center mt-3 p-3 bg-primary bg-opacity-10 rounded-3">
                    <strong>Grand Total:</strong>
                    <h4 class="mb-0 fw-bold text-primary" id="grand-total">0 RWF</h4>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-1"></i>Create Bill
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

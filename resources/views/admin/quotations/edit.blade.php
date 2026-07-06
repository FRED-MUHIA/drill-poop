@extends('layouts.admin')
@section('title', 'Edit '.$quotation->quotation_number)
@section('page-title', 'Edit Quotation')

@section('content')
<div class="admin-heading"><div><h2>{{ $quotation->quotation_number }}</h2><p>Update customer details, items, or status.</p></div><a class="admin-secondary" href="{{ route('admin.quotations.show', $quotation) }}"><i class="fa-solid fa-arrow-left"></i> Back</a></div>

<form method="POST" action="{{ route('admin.quotations.update', $quotation) }}" class="invoice-create-grid">
    @csrf @method('PUT')
    <div>
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Customer</h3></div></div>
            <div class="form-grid two">
                <label class="span-two">Customer or company name<input type="text" name="customer_name" value="{{ old('customer_name', $quotation->customer_name) }}" required></label>
                <label>Email<input type="email" name="customer_email" value="{{ old('customer_email', $quotation->customer_email) }}"></label>
                <label>Phone<input type="text" name="customer_phone" value="{{ old('customer_phone', $quotation->customer_phone) }}"></label>
                <label class="span-two">Address<textarea name="customer_address" rows="3">{{ old('customer_address', $quotation->customer_address) }}</textarea></label>
            </div>
        </section>
        <section class="admin-panel form-panel invoice-items-panel">
            <div class="panel-head"><div><h3>Line items</h3></div><button class="admin-secondary small" type="button" id="addItem"><i class="fa-solid fa-plus"></i> Add line</button></div>
            <div class="invoice-items-head"><span>Description</span><span>Qty</span><span>Unit price</span><span>Total</span><span></span></div>
            <div id="quotationItems">
                @php($oldItems = old('items', $quotation->items->toArray() ?: [['description' => '', 'quantity' => 1, 'unit_price' => '']]))
                @foreach ($oldItems as $index => $item)
                    <div class="invoice-item-row">
                        <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" placeholder="Item description" required>
                        <input class="item-quantity" type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" min="0.01" step="0.01" required>
                        <input class="item-price" type="number" name="items[{{ $index }}][unit_price]" value="{{ $item['unit_price'] ?? '' }}" min="0" step="0.01" placeholder="0.00" required>
                        <strong class="item-total">KSH {{ number_format(($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0), 2) }}</strong>
                        <button class="remove-line" type="button" aria-label="Remove line"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Details</h3></div></div>
            <div class="form-grid">
                <label>Issue date<input type="date" name="issue_date" value="{{ old('issue_date', $quotation->issue_date->toDateString()) }}" required></label>
                <label>Expiry date<input type="date" name="expiry_date" value="{{ old('expiry_date', $quotation->expiry_date?->toDateString() ?? now()->addDays(30)->toDateString()) }}"></label>
                <label>Status<select name="status">@foreach(['draft'=>'Draft','sent'=>'Sent','accepted'=>'Accepted','rejected'=>'Rejected','expired'=>'Expired'] as $v=>$l)<option value="{{ $v }}" @selected(old('status', $quotation->status)===$v)>{{ $l }}</option>@endforeach</select></label>
                <label>Tax rate (%)<input id="taxRate" type="number" name="tax_rate" value="{{ old('tax_rate', $quotation->tax_rate) }}" min="0" max="100" step="0.01" required></label>
                <label class="span-two">Notes<textarea name="notes" rows="4">{{ old('notes', $quotation->notes) }}</textarea></label>
            </div>
        </section>
        <section class="admin-panel invoice-summary"><h3>Summary</h3><p><span>Subtotal</span><strong id="invoiceSubtotal">KSH {{ number_format($quotation->subtotal, 2) }}</strong></p><p><span>Tax</span><strong id="invoiceTax">KSH {{ number_format($quotation->tax_amount, 2) }}</strong></p><p class="summary-total"><span>Total</span><strong id="invoiceTotal">KSH {{ number_format($quotation->total, 2) }}</strong></p></section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save changes</button>
    </aside>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const items = document.getElementById('quotationItems');
    const taxRate = document.getElementById('taxRate');
    let nextIndex = items.children.length;
    const money = value => 'KSH ' + (value || 0).toLocaleString('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const calculate = () => {
        let subtotal = 0;
        items.querySelectorAll('.invoice-item-row').forEach(row => {
            const total = (parseFloat(row.querySelector('.item-quantity').value) || 0) * (parseFloat(row.querySelector('.item-price').value) || 0);
            row.querySelector('.item-total').textContent = money(total);
            subtotal += total;
        });
        const tax = subtotal * ((parseFloat(taxRate.value) || 0) / 100);
        document.getElementById('invoiceSubtotal').textContent = money(subtotal);
        document.getElementById('invoiceTax').textContent = money(tax);
        document.getElementById('invoiceTotal').textContent = money(subtotal + tax);
    };
    document.getElementById('addItem').addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'invoice-item-row';
        row.innerHTML = `<input type="text" name="items[${nextIndex}][description]" placeholder="Item description" required><input class="item-quantity" type="number" name="items[${nextIndex}][quantity]" value="1" min="0.01" step="0.01" required><input class="item-price" type="number" name="items[${nextIndex}][unit_price]" min="0" step="0.01" placeholder="0.00" required><strong class="item-total">KSH 0.00</strong><button class="remove-line" type="button" aria-label="Remove line"><i class="fa-solid fa-xmark"></i></button>`;
        items.appendChild(row); nextIndex++;
    });
    items.addEventListener('input', calculate);
    taxRate.addEventListener('input', calculate);
    items.addEventListener('click', event => {
        const button = event.target.closest('.remove-line');
        if (!button || items.children.length === 1) return;
        button.closest('.invoice-item-row').remove(); calculate();
    });
    calculate();
})();
</script>
@endpush

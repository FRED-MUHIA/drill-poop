@extends('layouts.admin')
@section('title', 'Record Payment')
@section('page-title', 'Record Payment')

@section('content')
<div class="admin-heading"><div><h2>Create a receipt</h2><p>Record a payment against an outstanding invoice.</p></div><a class="admin-secondary" href="{{ route('admin.receipts.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a></div>

<form class="admin-form-layout receipt-form-layout" method="POST" action="{{ route('admin.receipts.store') }}">
    @csrf
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Payment information</h3><p>Select the invoice and enter the amount received.</p></div></div>
        <div class="form-grid two">
            <label class="span-two">Invoice<select name="invoice_id" id="receiptInvoice" required><option value="">Select outstanding invoice</option>@foreach($invoices as $invoice)@php($balance = max(0, $invoice->total - ($invoice->receipts_sum_amount ?? 0)))<option value="{{ $invoice->id }}" data-balance="{{ $balance }}" @selected((int)old('invoice_id', $selectedInvoice) === $invoice->id)>{{ $invoice->invoice_number }} — {{ $invoice->customer_name }} (KSH {{ number_format($balance, 2) }} due)</option>@endforeach</select></label>
            <label>Payment date<input type="date" name="receipt_date" value="{{ old('receipt_date', now()->toDateString()) }}" required></label>
            <label>Amount received (KSH)<input id="receiptAmount" type="number" name="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required></label>
            <label>Payment method<select name="payment_method" required>@foreach(['cash'=>'Cash','card'=>'Card','bank_transfer'=>'Bank transfer','mobile_money'=>'Mobile money','cheque'=>'Cheque','other'=>'Other'] as $value=>$label)<option value="{{ $value }}" @selected(old('payment_method')===$value)>{{ $label }}</option>@endforeach</select></label>
            <label>Payment reference<input type="text" name="reference" value="{{ old('reference') }}" placeholder="Transaction or cheque number"></label>
            <label class="span-two">Notes<textarea name="notes" rows="4">{{ old('notes') }}</textarea></label>
        </div>
    </section>
    <aside class="form-side">
        <section class="admin-panel payment-preview"><span>Outstanding balance</span><strong id="outstandingBalance">KSH 0.00</strong><p>The invoice status updates automatically after this payment.</p></section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-receipt"></i> Save and create receipt</button>
    </aside>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const invoice = document.getElementById('receiptInvoice');
    const amount = document.getElementById('receiptAmount');
    const output = document.getElementById('outstandingBalance');
    const update = () => {
        const balance = parseFloat(invoice.selectedOptions[0]?.dataset.balance || 0);
        output.textContent = 'KSH ' + (balance || 0).toLocaleString('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        amount.max = balance || '';
        if (!amount.value && balance) amount.value = balance.toFixed(2);
    };
    invoice.addEventListener('change', update); update();
})();
</script>
@endpush

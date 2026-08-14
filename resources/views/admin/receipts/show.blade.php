@extends('layouts.admin')
@section('title', $receipt->receipt_number)
@section('page-title', 'Receipt '.$receipt->receipt_number)

@section('content')
<div class="admin-heading no-print">
    <div><h2>{{ $receipt->receipt_number }}</h2><p>Payment recorded {{ $receipt->created_at->format('M d, Y \a\t g:i A') }}</p></div>
    <div class="heading-actions">
        @if($receipt->invoice->customer_email)
            <form method="POST" action="{{ route('admin.receipts.send', $receipt) }}">@csrf<button class="admin-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Email receipt</button></form>
        @else
            <button class="admin-secondary" type="button" disabled title="Add a customer email before sending"><i class="fa-solid fa-paper-plane"></i> Email receipt</button>
        @endif
        <a class="admin-secondary" href="{{ route('admin.receipts.download', $receipt) }}"><i class="fa-solid fa-file-pdf"></i> PDF</a>
        <a class="admin-secondary" href="{{ route('admin.invoices.show', $receipt->invoice) }}"><i class="fa-solid fa-file-invoice"></i> Invoice</a>
        <button class="admin-secondary" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print receipt</button>
    </div>
</div>

<article class="financial-document receipt-document">
    <header class="document-head"><div class="document-brand"><span><i class="fa-solid fa-screwdriver-wrench"></i></span><div><strong>DRILLPOP</strong><small>SOLUTIONS</small></div></div><div class="document-title"><span class="status paid">Payment received</span><h1>RECEIPT</h1><strong>{{ $receipt->receipt_number }}</strong></div></header>
    <div class="receipt-hero"><small>Amount received</small><strong>KSH {{ number_format($receipt->amount, 2) }}</strong><span>on {{ $receipt->receipt_date->format('F d, Y') }}</span></div>
    <div class="document-meta receipt-meta"><section><small>Received from</small><h3>{{ $receipt->invoice->customer_name }}</h3><p>{{ $receipt->invoice->customer_email }}@if($receipt->invoice->customer_email && $receipt->invoice->customer_phone)<br>@endif{{ $receipt->invoice->customer_phone }}</p></section><section><dl><div><dt>Invoice</dt><dd>{{ $receipt->invoice->invoice_number }}</dd></div><div><dt>Payment method</dt><dd>{{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}</dd></div><div><dt>Reference</dt><dd>{{ $receipt->reference ?: '—' }}</dd></div><div><dt>Received by</dt><dd>{{ $receipt->receiver?->name ?? 'Drillpop Admin' }}</dd></div></dl></section></div>
    @if($receipt->notes)<div class="receipt-notes"><small>Notes</small><p>{{ $receipt->notes }}</p></div>@endif
    <footer class="document-footer"><p>Thank you. This receipt confirms your payment.</p><span>{{ App\Models\ContentBlock::get('site_email', 'info@drillpop.co.ke') }} · {{ App\Models\ContentBlock::get('site_phone', '0797 339764') }}</span></footer>
</article>
@endsection

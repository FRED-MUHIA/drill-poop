@extends('layouts.admin')
@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice '.$invoice->invoice_number)

@section('content')
<div class="admin-heading no-print">
    <div><h2>{{ $invoice->invoice_number }}</h2><p>Created {{ $invoice->created_at->format('M d, Y \a\t g:i A') }}</p></div>
    <div class="heading-actions">
        @if($invoice->customer_email)
            <form method="POST" action="{{ route('admin.invoices.send', $invoice) }}">@csrf<button class="admin-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Email invoice</button></form>
        @else
            <button class="admin-secondary" type="button" disabled title="Add a customer email before sending"><i class="fa-solid fa-paper-plane"></i> Email invoice</button>
        @endif
        <a class="admin-secondary" href="{{ route('admin.invoices.download', $invoice) }}"><i class="fa-solid fa-file-pdf"></i> PDF</a>
        <button class="admin-secondary" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        @if($invoice->balance > 0)<a class="admin-primary" href="{{ route('admin.receipts.create', ['invoice' => $invoice->id]) }}"><i class="fa-solid fa-receipt"></i> Record payment</a>@endif
    </div>
</div>

<article class="financial-document invoice-document">
    <header class="document-head"><div class="document-brand"><span><i class="fa-solid fa-screwdriver-wrench"></i></span><div><strong>DRILLPOP</strong><small>SOLUTIONS</small></div></div><div class="document-title"><span class="status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span><h1>INVOICE</h1><strong>{{ $invoice->invoice_number }}</strong></div></header>
    <div class="document-meta"><section><small>Bill to</small><h3>{{ $invoice->customer_name }}</h3>@if($invoice->customer_address)<p>{!! nl2br(e($invoice->customer_address)) !!}</p>@endif<p>{{ $invoice->customer_email }}@if($invoice->customer_email && $invoice->customer_phone)<br>@endif{{ $invoice->customer_phone }}</p></section><section><dl><div><dt>Issue date</dt><dd>{{ $invoice->issue_date->format('F d, Y') }}</dd></div><div><dt>Due date</dt><dd>{{ $invoice->due_date?->format('F d, Y') ?? 'On receipt' }}</dd></div><div><dt>Created by</dt><dd>{{ $invoice->creator?->name ?? 'Drillpop Admin' }}</dd></div></dl></section></div>
    <table class="document-table"><thead><tr><th>Description</th><th>Quantity</th><th>Unit price</th><th>Amount</th></tr></thead><tbody>@foreach($invoice->items as $item)<tr><td>{{ $item->description }}</td><td>{{ number_format($item->quantity, 2) }}</td><td>KSH {{ number_format($item->unit_price, 2) }}</td><td>KSH {{ number_format($item->total, 2) }}</td></tr>@endforeach</tbody></table>
    <div class="document-bottom"><div>@if($invoice->notes)<small>Notes</small><p>{{ $invoice->notes }}</p>@endif</div><dl class="document-totals"><div><dt>Subtotal</dt><dd>KSH {{ number_format($invoice->subtotal, 2) }}</dd></div><div><dt>Tax ({{ number_format($invoice->tax_rate, 2) }}%)</dt><dd>KSH {{ number_format($invoice->tax_amount, 2) }}</dd></div><div class="grand-total"><dt>Total</dt><dd>KSH {{ number_format($invoice->total, 2) }}</dd></div><div><dt>Paid</dt><dd>KSH {{ number_format($invoice->paid_amount, 2) }}</dd></div><div class="balance-total"><dt>Balance due</dt><dd>KSH {{ number_format($invoice->balance, 2) }}</dd></div></dl></div>
    <footer class="document-footer"><p>Thank you for choosing Drillpop Solutions.</p><span>{{ App\Models\ContentBlock::get('site_email', 'info@drillpop.co.ke') }} · {{ App\Models\ContentBlock::get('site_phone', '0797 339764') }}</span></footer>
</article>

@if($invoice->receipts->isNotEmpty())<section class="admin-panel payment-history no-print"><div class="panel-head"><div><h3>Payment history</h3></div></div>@foreach($invoice->receipts as $receipt)<a href="{{ route('admin.receipts.show', $receipt) }}"><span>{{ $receipt->receipt_date->format('M d, Y') }}</span><strong>{{ $receipt->receipt_number }}</strong><em>{{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}</em><b>KSH {{ number_format($receipt->amount, 2) }}</b></a>@endforeach</section>@endif

@if($invoice->verification_code)<section class="admin-panel no-print" style="margin-top:24px">
    <div class="panel-head"><div><h3>Share invoice</h3></div></div>
    <div class="form-grid two" style="margin:16px">
        <div>
            <label style="font-weight:700;font-size:12px;color:#6b7d8c;margin-bottom:4px;display:block">Verification code</label>
            <code style="font-size:14px;background:#f4f7f9;padding:8px 12px;border-radius:6px;display:inline-block">{{ $invoice->verification_code }}</code>
        </div>
        <div>
            <label style="font-weight:700;font-size:12px;color:#6b7d8c;margin-bottom:4px;display:block">QR code</label>
            <img src="https://chart.googleapis.com/chart?cht=qr&chs=120x120&chl={{ urlencode(route('invoice.share', $invoice->verification_code)) }}" alt="QR" style="border-radius:8px" width="120" height="120">
        </div>
        <div>
            <label style="font-weight:700;font-size:12px;color:#6b7d8c;margin-bottom:4px;display:block">Share invoice link</label>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <input id="invoiceLink" type="text" value="{{ route('invoice.share', $invoice->verification_code) }}" readonly style="flex:1;min-width:200px;padding:8px 10px;border:1px solid #d1d9e6;border-radius:6px;font-size:12px;background:#fff" onclick="this.select()">
                <a class="admin-primary small" href="{{ route('invoice.share', $invoice->verification_code) }}" target="_blank" style="display:inline-flex"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open</a>
                <button class="admin-secondary small" type="button" style="display:inline-flex" onclick="document.getElementById('invoiceLink').select();navigator.clipboard.writeText(document.getElementById('invoiceLink').value)"><i class="fa-solid fa-copy"></i> Copy</button>
            </div>
        </div>
        <div>
            <label style="font-weight:700;font-size:12px;color:#6b7d8c;margin-bottom:4px;display:block">Download PDF</label>
            <a class="admin-primary small" href="{{ route('admin.invoices.download', $invoice) }}" style="display:inline-flex"><i class="fa-solid fa-file-pdf"></i> Download invoice</a>
        </div>
    </div>
</section>@endif
@endsection

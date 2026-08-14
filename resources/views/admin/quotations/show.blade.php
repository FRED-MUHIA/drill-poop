@extends('layouts.admin')
@section('title', $quotation->quotation_number)
@section('page-title', 'Quotation '.$quotation->quotation_number)

@section('content')
<div class="admin-heading no-print">
    <div><h2>{{ $quotation->quotation_number }}</h2><p>Created {{ $quotation->created_at->format('M d, Y \a\t g:i A') }}</p></div>
    <div class="heading-actions">
        @if($quotation->customer_email)
            <form method="POST" action="{{ route('admin.quotations.send', $quotation) }}">@csrf<button class="admin-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Email quotation</button></form>
        @else
            <button class="admin-secondary" type="button" disabled title="Add a customer email before sending"><i class="fa-solid fa-paper-plane"></i> Email quotation</button>
        @endif
        <a class="admin-secondary" href="{{ route('admin.quotations.download', $quotation) }}"><i class="fa-solid fa-file-pdf"></i> PDF</a>
        <a class="admin-secondary" href="{{ route('admin.quotations.edit', $quotation) }}"><i class="fa-solid fa-pen"></i> Edit</a>
        <button class="admin-secondary" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
    </div>
</div>

<article class="financial-document invoice-document">
    <header class="document-head"><div class="document-brand"><span><i class="fa-solid fa-screwdriver-wrench"></i></span><div><strong>DRILLPOP</strong><small>SOLUTIONS</small></div></div><div class="document-title"><span class="status {{ $quotation->status }}">{{ ucfirst($quotation->status) }}</span><h1>QUOTATION</h1><strong>{{ $quotation->quotation_number }}</strong></div></header>
    <div class="document-meta"><section><small>Prepared for</small><h3>{{ $quotation->customer_name }}</h3>@if($quotation->customer_address)<p>{!! nl2br(e($quotation->customer_address)) !!}</p>@endif<p>{{ $quotation->customer_email }}@if($quotation->customer_email && $quotation->customer_phone)<br>@endif{{ $quotation->customer_phone }}</p></section><section><dl><div><dt>Issue date</dt><dd>{{ $quotation->issue_date->format('F d, Y') }}</dd></div><div><dt>Expiry date</dt><dd>{{ $quotation->expiry_date?->format('F d, Y') ?? 'N/A' }}</dd></div><div><dt>Created by</dt><dd>{{ $quotation->creator?->name ?? 'Drillpop Admin' }}</dd></div></dl></section></div>
    <table class="document-table"><thead><tr><th>Description</th><th>Quantity</th><th>Unit price</th><th>Amount</th></tr></thead><tbody>@foreach($quotation->items as $item)<tr><td>{{ $item->description }}</td><td>{{ number_format($item->quantity, 2) }}</td><td>KSH {{ number_format($item->unit_price, 2) }}</td><td>KSH {{ number_format($item->total, 2) }}</td></tr>@endforeach</tbody></table>
    <div class="document-bottom"><div>@if($quotation->notes)<small>Notes</small><p>{{ $quotation->notes }}</p>@endif</div><dl class="document-totals"><div><dt>Subtotal</dt><dd>KSH {{ number_format($quotation->subtotal, 2) }}</dd></div><div><dt>Tax ({{ number_format($quotation->tax_rate, 2) }}%)</dt><dd>KSH {{ number_format($quotation->tax_amount, 2) }}</dd></div><div class="grand-total"><dt>Total</dt><dd>KSH {{ number_format($quotation->total, 2) }}</dd></div></dl></div>
    <footer class="document-footer"><p>Thank you for considering Drillpop Solutions.</p><span>This quotation is valid until {{ $quotation->expiry_date?->format('F d, Y') ?? '30 days from issue' }}.</span></footer>
</article>

<form method="POST" action="{{ route('admin.quotations.destroy', $quotation) }}" class="no-print" style="margin-top:16px" onsubmit="return confirm('Delete this quotation?')">@csrf @method('DELETE')<button class="admin-danger" type="submit"><i class="fa-solid fa-trash"></i> Delete quotation</button></form>
@endsection

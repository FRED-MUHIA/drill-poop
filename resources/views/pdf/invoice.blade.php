<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }} - Drillpop Solutions</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #17354f; font-family: Arial, sans-serif; font-size: 11px; line-height: 1.5; }
        .doc { padding: 34px 42px; }
        .head { width: 100%; border-bottom: 3px solid #15549b; padding-bottom: 18px; margin-bottom: 24px; }
        .head td { vertical-align: top; }
        .brand-wrap { width: 100%; border-collapse: collapse; }
        .logo-cell { width: 170px; padding-right: 12px; }
        .logo { width: 160px; max-height: 58px; object-fit: contain; }
        .logo-fallback { width: 46px; height: 46px; padding-top: 13px; background: #20b8b8; color: #15549b; text-align: center; font-weight: 700; }
        .brand { font-size: 18px; font-weight: 700; letter-spacing: 2px; color: #15549b; }
        .brand small { display: block; margin-top: 2px; color: #159697; font-size: 8px; letter-spacing: 2px; }
        .company-lines { margin-top: 7px; color: #6b7d8c; font-size: 9px; line-height: 1.45; }
        .title { text-align: right; font-size: 28px; letter-spacing: 3px; color: #15549b; font-weight: 700; }
        .number { text-align: right; color: #6b7d8c; font-size: 11px; }
        .meta { width: 100%; margin-bottom: 26px; }
        .meta td { width: 50%; vertical-align: top; padding: 0 20px 0 0; }
        .label { color: #159697; font-size: 8px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        h3 { margin: 6px 0; font-size: 15px; }
        dl { margin: 0; }
        dt, dd { display: inline-block; width: 48%; margin: 0; padding: 5px 0; border-bottom: 1px solid #e1e8ed; }
        dt { color: #6b7d8c; }
        dd { text-align: right; font-weight: 700; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .items th { padding: 10px; background: #15549b; color: #fff; text-align: left; font-size: 9px; text-transform: uppercase; }
        .items th:not(:first-child), .items td:not(:first-child) { text-align: right; }
        .items td { padding: 11px 10px; border-bottom: 1px solid #e1e8ed; }
        .totals { width: 285px; margin-left: auto; }
        .totals div { clear: both; padding: 7px 0; border-bottom: 1px solid #e1e8ed; }
        .totals span:last-child { float: right; font-weight: 700; }
        .totals .grand { border-top: 2px solid #15549b; border-bottom: 2px solid #15549b; color: #15549b; font-size: 14px; font-weight: 700; }
        .totals .balance { color: #c62828; font-weight: 700; }
        .notes { margin-top: 24px; color: #6b7d8c; }
        .footer { margin-top: 32px; padding-top: 14px; border-top: 1px solid #e1e8ed; color: #6b7d8c; text-align: center; font-size: 10px; }
        .verify { margin-top: 8px; color: #159697; font-size: 9px; }
    </style>
</head>
<body>
<div class="doc">
    @include('pdf.partials.company-head', ['title' => 'INVOICE', 'number' => $invoice->invoice_number, 'company' => $company])
    <table class="meta"><tr><td><div class="label">Bill to</div><h3>{{ $invoice->customer_name }}</h3>@if($invoice->customer_address)<p>{!! nl2br(e($invoice->customer_address)) !!}</p>@endif<p>{{ $invoice->customer_email }}<br>{{ $invoice->customer_phone }}</p></td><td><dl><dt>Issue date</dt><dd>{{ $invoice->issue_date->format('F d, Y') }}</dd><dt>Due date</dt><dd>{{ $invoice->due_date?->format('F d, Y') ?? 'On receipt' }}</dd><dt>Status</dt><dd>{{ ucfirst($invoice->status) }}</dd></dl></td></tr></table>
    <table class="items"><thead><tr><th>Description</th><th>Qty</th><th>Unit price</th><th>Amount</th></tr></thead><tbody>@foreach($invoice->items as $item)<tr><td>{{ $item->description }}</td><td>{{ number_format($item->quantity, 2) }}</td><td>KSH {{ number_format($item->unit_price, 2) }}</td><td>KSH {{ number_format($item->total, 2) }}</td></tr>@endforeach</tbody></table>
    <div class="totals"><div><span>Subtotal</span><span>KSH {{ number_format($invoice->subtotal, 2) }}</span></div><div><span>Tax ({{ number_format($invoice->tax_rate, 2) }}%)</span><span>KSH {{ number_format($invoice->tax_amount, 2) }}</span></div><div class="grand"><span>Total</span><span>KSH {{ number_format($invoice->total, 2) }}</span></div><div><span>Paid</span><span>KSH {{ number_format($invoice->paid_amount, 2) }}</span></div><div class="balance"><span>Balance due</span><span>KSH {{ number_format($invoice->balance, 2) }}</span></div></div>
    @if($invoice->notes)<div class="notes"><strong>Notes</strong><p>{{ $invoice->notes }}</p></div>@endif
    @include('pdf.partials.company-footer', ['message' => 'Thank you for choosing Drillpop Solutions.', 'extra' => 'Verification code: '.$invoice->verification_code, 'company' => $company])
</div>
</body>
</html>

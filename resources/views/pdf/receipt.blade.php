<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $receipt->receipt_number }} - Drillpop Solutions</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #17354f; font-family: Arial, sans-serif; font-size: 11px; line-height: 1.5; }
        .doc { padding: 34px 42px; }
        .head { width: 100%; border-bottom: 3px solid #15549b; padding-bottom: 18px; margin-bottom: 24px; }
        .head td { vertical-align: top; }
        .brand-wrap { width: 100%; border-collapse: collapse; }
        .logo-cell { width: 112px; padding-right: 12px; }
        .logo { width: 104px; max-height: 54px; object-fit: contain; }
        .logo-fallback { width: 46px; height: 46px; padding-top: 13px; background: #20b8b8; color: #15549b; text-align: center; font-weight: 700; }
        .brand { font-size: 18px; font-weight: 700; letter-spacing: 2px; color: #15549b; }
        .brand small { display: block; margin-top: 2px; color: #159697; font-size: 8px; letter-spacing: 2px; }
        .company-lines { margin-top: 7px; color: #6b7d8c; font-size: 9px; line-height: 1.45; }
        .title { text-align: right; font-size: 28px; letter-spacing: 3px; color: #15549b; font-weight: 700; }
        .number { text-align: right; color: #6b7d8c; font-size: 11px; }
        .hero { margin: 26px 0; padding: 24px; background: #15549b; color: #fff; text-align: center; }
        .hero small, .hero strong, .hero span { display: block; }
        .hero small { color: #a8e6da; font-size: 8px; text-transform: uppercase; }
        .hero strong { margin: 8px 0; font-size: 32px; }
        .meta { width: 100%; margin-bottom: 24px; }
        .meta td { width: 50%; vertical-align: top; padding: 0 20px 0 0; }
        .label { color: #159697; font-size: 8px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        h3 { margin: 6px 0; font-size: 15px; }
        dl { margin: 0; }
        dt, dd { display: inline-block; width: 48%; margin: 0; padding: 5px 0; border-bottom: 1px solid #e1e8ed; }
        dt { color: #6b7d8c; }
        dd { text-align: right; font-weight: 700; }
        .notes { margin-top: 24px; padding: 14px; background: #f4f7f9; color: #6b7d8c; }
        .footer { margin-top: 32px; padding-top: 14px; border-top: 1px solid #e1e8ed; color: #6b7d8c; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
<div class="doc">
    @include('pdf.partials.company-head', ['title' => 'RECEIPT', 'number' => $receipt->receipt_number, 'company' => $company])
    <div class="hero"><small>Amount received</small><strong>KSH {{ number_format($receipt->amount, 2) }}</strong><span>on {{ $receipt->receipt_date->format('F d, Y') }}</span></div>
    <table class="meta"><tr><td><div class="label">Received from</div><h3>{{ $receipt->invoice->customer_name }}</h3><p>{{ $receipt->invoice->customer_email }}<br>{{ $receipt->invoice->customer_phone }}</p></td><td><dl><dt>Invoice</dt><dd>{{ $receipt->invoice->invoice_number }}</dd><dt>Payment</dt><dd>{{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}</dd><dt>Reference</dt><dd>{{ $receipt->reference ?: '-' }}</dd><dt>Received by</dt><dd>{{ $receipt->receiver?->name ?? 'Drillpop Admin' }}</dd></dl></td></tr></table>
    @if($receipt->notes)<div class="notes"><strong>Notes</strong><p>{{ $receipt->notes }}</p></div>@endif
    @include('pdf.partials.company-footer', ['message' => 'Thank you. This receipt confirms your payment.', 'company' => $company])
</div>
</body>
</html>

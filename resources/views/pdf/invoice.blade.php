<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }} — Drillpop Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', Arial, sans-serif; color: #17354f; font-size: 11px; line-height: 1.5; background: #f4f7f9; }
        .print-shell { max-width: 900px; margin: 20px auto; background: #fff; padding: 40px 50px; border-radius: 12px; box-shadow: 0 20px 48px rgba(16,63,120,.1); }
        .doc-head { display: flex; align-items: flex-start; justify-content: space-between; padding-bottom: 24px; border-bottom: 3px solid #15549b; margin-bottom: 24px; }
        .doc-brand { display: flex; align-items: center; gap: 10px; }
        .doc-brand .logo { width: 44px; height: 44px; display: grid; place-items: center; border: 3px solid #5bc3aa; border-radius: 10px 3px; background: #20b8b8; color: #15549b; font-size: 16px; font-weight: 700; }
        .doc-brand strong { display: block; font-size: 17px; letter-spacing: 2px; color: #17354f; }
        .doc-brand small { display: block; margin-top: 2px; color: #159697; font-size: 8px; letter-spacing: 2px; }
        .doc-title { text-align: right; }
        .doc-title h1 { font-size: 28px; letter-spacing: 4px; color: #15549b; margin: 6px 0 2px; }
        .doc-title strong { font-size: 11px; color: #6b7d8c; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .status.paid { background: #dbf4e9; color: #237052; }
        .status.unpaid { background: #fff3e0; color: #b8860b; }
        .status.partial { background: #e3f2fd; color: #1565c0; }
        .status.overdue { background: #fce4ec; color: #c62828; }
        .meta { display: flex; gap: 40px; margin-bottom: 28px; }
        .meta section { flex: 1; }
        .meta small { color: #159697; font-size: 8px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        .meta h3 { margin: 6px 0 4px; font-size: 14px; color: #17354f; }
        .meta p { color: #6b7d8c; font-size: 10px; }
        .meta dl { margin: 0; }
        .meta dl > div { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #e1e8ed; font-size: 10px; }
        .meta dt { color: #6b7d8c; }
        .meta dd { margin: 0; font-weight: 700; color: #17354f; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th { padding: 10px 12px; background: #15549b; color: #fff; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 1px; }
        th:nth-child(n+2) { text-align: right; }
        td { padding: 12px; border-bottom: 1px solid #e1e8ed; font-size: 10px; color: #17354f; }
        td:nth-child(n+2) { text-align: right; }
        .totals { margin-left: auto; width: 280px; }
        .totals > div { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e1e8ed; font-size: 11px; }
        .totals .grand { border-top: 2px solid #17354f; border-bottom: 2px solid #17354f; font-size: 14px; font-weight: 700; color: #17354f; }
        .totals .balance { color: #c62828; font-weight: 700; }
        .notes { margin-top: 28px; padding-top: 16px; border-top: 1px solid #e1e8ed; }
        .notes small { color: #159697; font-size: 8px; text-transform: uppercase; font-weight: 700; }
        .notes p { margin-top: 6px; color: #6b7d8c; font-size: 10px; }
        .footer { margin-top: 32px; padding-top: 16px; border-top: 1px solid #e1e8ed; text-align: center; font-size: 10px; color: #6b7d8c; }
        .footer p { margin-bottom: 4px; }
        .verify-badge { margin-top: 12px; text-align: center; font-size: 9px; color: #159697; }
        .no-print { text-align: center; margin: 16px 0; }
        .no-print button { padding: 10px 24px; background: #15549b; color: #fff; border: none; border-radius: 6px; font-family: inherit; font-size: 13px; cursor: pointer; }
        .no-print button:hover { background: #0f3d73; }
        @media print {
            body { background: none; padding: 0; }
            .print-shell { max-width: 100%; margin: 0; padding: 40px 50px; border-radius: 0; box-shadow: none; }
            .no-print { display: none; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()"><i class="fa-solid fa-file-pdf"></i> Save as PDF</button>
        <p style="margin-top:8px;font-size:12px;color:#6b7d8c">Click the button above, then choose "Save as PDF" in the print dialog.</p>
    </div>

    <div class="print-shell">
        <div class="doc-head">
            <div class="doc-brand">
                <div class="logo">DP</div>
                <div><strong>DRILLPOP</strong><small>SOLUTIONS</small></div>
            </div>
            <div class="doc-title">
                <span class="status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
                <h1>INVOICE</h1>
                <strong>{{ $invoice->invoice_number }}</strong>
            </div>
        </div>

        <div class="meta">
            <section>
                <small>Bill to</small>
                <h3>{{ $invoice->customer_name }}</h3>
                @if($invoice->customer_address)<p>{!! nl2br(e($invoice->customer_address)) !!}</p>@endif
                <p>{{ $invoice->customer_email }}<br>{{ $invoice->customer_phone }}</p>
            </section>
            <section>
                <dl>
                    <div><dt>Issue date</dt><dd>{{ $invoice->issue_date->format('F d, Y') }}</dd></div>
                    <div><dt>Due date</dt><dd>{{ $invoice->due_date?->format('F d, Y') ?? 'On receipt' }}</dd></div>
                    <div><dt>Created by</dt><dd>{{ $invoice->creator?->name ?? 'Drillpop Admin' }}</dd></div>
                </dl>
            </section>
        </div>

        <table>
            <thead><tr><th>Description</th><th>Qty</th><th>Unit price</th><th>Amount</th></tr></thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->quantity, 2) }}</td>
                    <td>KSH {{ number_format($item->unit_price, 2) }}</td>
                    <td>KSH {{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div><span>Subtotal</span><span>KSH {{ number_format($invoice->subtotal, 2) }}</span></div>
            <div><span>Tax ({{ number_format($invoice->tax_rate, 2) }}%)</span><span>KSH {{ number_format($invoice->tax_amount, 2) }}</span></div>
            <div class="grand"><span>Total</span><span>KSH {{ number_format($invoice->total, 2) }}</span></div>
            <div><span>Paid</span><span>KSH {{ number_format($invoice->paid_amount, 2) }}</span></div>
            <div class="balance"><span>Balance due</span><span>KSH {{ number_format($invoice->balance, 2) }}</span></div>
        </div>

        @if($invoice->notes)
        <div class="notes"><small>Notes</small><p>{{ $invoice->notes }}</p></div>
        @endif

        <div class="footer">
            <p>Thank you for choosing Drillpop Solutions.</p>
            <span>{{ App\Models\ContentBlock::get('site_email', 'info@drillpop.co.ke') }} &middot; {{ App\Models\ContentBlock::get('site_phone', '0797 339764') }}</span>
            <div class="verify-badge">Verification code: {{ $invoice->verification_code }}</div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" class="no-print">
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Invoice — {{ $invoice->invoice_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f4f7f9; font-family: Ubuntu, Arial, sans-serif; color: #17354f; padding: 20px; }
        .verify-card { width: min(560px, 100%); padding: 40px; background: #fff; border-radius: 12px; box-shadow: 0 20px 48px rgba(16,63,120,.1); text-align: center; }
        .verify-icon { width: 64px; height: 64px; margin: 0 auto 16px; display: grid; place-items: center; border-radius: 50%; background: #dcf5ef; color: #159697; font-size: 28px; }
        h1 { margin: 0 0 24px; font-size: 26px; }
        .verify-status { display: inline-flex; padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; text-transform: uppercase; }
        .verify-status.paid { background: #dbf4e9; color: #237052; }
        .verify-status.unpaid { background: #fff3e0; color: #b8860b; }
        .verify-status.partial { background: #e3f2fd; color: #1565c0; }
        .verify-status.overdue { background: #fce4ec; color: #c62828; }
        .verify-meta { margin: 20px 0; display: grid; gap: 10px; font-size: 14px; }
        .verify-meta strong { color: #15549b; }
        .verify-table { width: 100%; border-collapse: collapse; margin: 20px 0; text-align: left; font-size: 13px; }
        .verify-table th { padding: 10px 12px; background: #15549b; color: #fff; font-size: 10px; text-transform: uppercase; }
        .verify-table td { padding: 12px; border-bottom: 1px solid #e1e8ed; }
        .verify-total { display: flex; justify-content: flex-end; gap: 24px; padding: 12px 0; border-top: 2px solid #17354f; font-size: 15px; font-weight: 700; }
        .verify-footer { margin-top: 24px; padding-top: 20px; border-top: 1px solid #e1e8ed; font-size: 12px; color: #6b7d8c; }
        .verify-badge { display: inline-block; margin-top: 16px; padding: 6px 14px; border-radius: 4px; background: #e8f5e9; color: #2e7d32; font-size: 11px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="verify-icon"><i class="fa-regular fa-circle-check"></i></div>
        <h1>Invoice Verification</h1>
        <span class="verify-status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
        <div class="verify-meta">
            <span><strong>{{ $invoice->invoice_number }}</strong></span>
            <span>{{ $invoice->customer_name }}</span>
            <span>Issued {{ $invoice->issue_date->format('F d, Y') }} @if($invoice->due_date)&middot; Due {{ $invoice->due_date->format('F d, Y') }}@endif</span>
        </div>

        @if($invoice->items->isNotEmpty())
        <table class="verify-table">
            <thead><tr><th>Description</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->quantity) }}</td>
                    <td>KSH {{ number_format($item->unit_price, 2) }}</td>
                    <td>KSH {{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="verify-total">
            <span>Total</span>
            <span>KSH {{ number_format($invoice->total, 2) }}</span>
        </div>

        <div class="verify-footer">
            <p>This document was issued by Drillpop Solutions and verified through the official verification portal.</p>
            <div class="verify-badge">&check; Verified Authentic</div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous">
</body>
</html>

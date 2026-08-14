<p>Hello {{ $receipt->invoice->customer_name }},</p>

<p>Please find attached receipt {{ $receipt->receipt_number }} confirming your payment of KSH {{ number_format($receipt->amount, 2) }} for invoice {{ $receipt->invoice->invoice_number }}.</p>

<p>Thank you. We appreciate your business.</p>

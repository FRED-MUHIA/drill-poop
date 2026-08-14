<p>Hello {{ $invoice->customer_name }},</p>

<p>Please find attached invoice {{ $invoice->invoice_number }} for KSH {{ number_format($invoice->total, 2) }}.</p>

@if($invoice->due_date)
<p>Payment is due by {{ $invoice->due_date->format('F d, Y') }}.</p>
@endif

@if($invoice->verification_code)
<p>You can also view and verify the invoice here: <a href="{{ route('invoice.share', $invoice->verification_code) }}">{{ route('invoice.share', $invoice->verification_code) }}</a></p>
@endif

<p>Thank you for choosing Drillpop Solutions.</p>

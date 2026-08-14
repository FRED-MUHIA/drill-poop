<p>Hello {{ $quotation->customer_name }},</p>

<p>Please find attached quotation {{ $quotation->quotation_number }} for KSH {{ number_format($quotation->total, 2) }}.</p>

@if($quotation->expiry_date)
<p>This quotation is valid until {{ $quotation->expiry_date->format('F d, Y') }}.</p>
@endif

<p>Thank you for considering Drillpop Solutions.</p>

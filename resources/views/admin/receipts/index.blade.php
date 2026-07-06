@extends('layouts.admin')
@section('title', 'Receipts')
@section('page-title', 'Receipts')

@section('content')
<div class="admin-heading"><div><h2>Payment receipts</h2><p>A complete record of customer payments received.</p></div><a class="admin-primary" href="{{ route('admin.receipts.create') }}"><i class="fa-solid fa-plus"></i> Record payment</a></div>
<section class="admin-panel"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Receipt</th><th>Invoice</th><th>Customer</th><th>Date</th><th>Method</th><th>Amount</th><th></th></tr></thead><tbody>
    @forelse($receipts as $receipt)<tr><td><a class="table-link" href="{{ route('admin.receipts.show', $receipt) }}">{{ $receipt->receipt_number }}</a></td><td><a href="{{ route('admin.invoices.show', $receipt->invoice) }}">{{ $receipt->invoice->invoice_number }}</a></td><td>{{ $receipt->invoice->customer_name }}</td><td>{{ $receipt->receipt_date->format('M d, Y') }}</td><td>{{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}</td><td><strong>KSH {{ number_format($receipt->amount, 2) }}</strong></td><td><a class="icon-action" href="{{ route('admin.receipts.show', $receipt) }}"><i class="fa-solid fa-arrow-right"></i></a></td></tr>
    @empty<tr><td colspan="7" class="empty-row">No receipts recorded yet.</td></tr>@endforelse
</tbody></table></div>
@if ($receipts->hasPages())<div class="admin-pagination">@if($receipts->onFirstPage())<span>Previous</span>@else<a href="{{ $receipts->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $receipts->currentPage() }} of {{ $receipts->lastPage() }}</small> @if($receipts->hasMorePages())<a href="{{ $receipts->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

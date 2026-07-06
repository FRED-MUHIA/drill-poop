@extends('layouts.admin')
@section('title', 'Quotations')
@section('page-title', 'Quotations')

@section('content')
<div class="admin-heading"><div><h2>Customer quotations</h2><p>Create, track, and manage price estimates.</p></div><a class="admin-primary" href="{{ route('admin.quotations.create') }}"><i class="fa-solid fa-plus"></i> New quotation</a></div>

<section class="admin-panel">
    <nav class="filter-tabs" aria-label="Quotation status">
        @foreach (['' => 'All', 'draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected', 'expired' => 'Expired'] as $value => $label)<a class="{{ $status === $value ? 'active' : '' }}" href="{{ route('admin.quotations.index', array_filter(['status' => $value])) }}">{{ $label }}</a>@endforeach
    </nav>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Quotation</th><th>Customer</th><th>Dates</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($quotations as $q)<tr>
            <td><a class="table-link" href="{{ route('admin.quotations.show', $q) }}">{{ $q->quotation_number }}</a></td>
            <td><strong>{{ $q->customer_name }}</strong><small>{{ $q->customer_email ?: $q->customer_phone }}</small></td>
            <td>{{ $q->issue_date->format('M d, Y') }}<small>@if($q->expiry_date)Expires {{ $q->expiry_date->format('M d, Y') }}@endif</small></td>
            <td>{{ $q->items_count }}</td>
            <td><strong>KSH {{ number_format($q->total, 2) }}</strong></td>
            <td><span class="status {{ $q->status }}">{{ ucfirst($q->status) }}</span></td>
            <td><a class="icon-action" href="{{ route('admin.quotations.show', $q) }}" aria-label="View quotation"><i class="fa-solid fa-arrow-right"></i></a></td>
        </tr>@empty<tr><td colspan="7" class="empty-row">No quotations found.</td></tr>@endforelse
    </tbody></table></div>
    @if ($quotations->hasPages())<div class="admin-pagination">@if($quotations->onFirstPage())<span>Previous</span>@else<a href="{{ $quotations->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $quotations->currentPage() }} of {{ $quotations->lastPage() }}</small> @if($quotations->hasMorePages())<a href="{{ $quotations->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

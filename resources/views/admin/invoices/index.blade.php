@extends('layouts.admin')
@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')
<div class="admin-heading"><div><h2>Customer invoices</h2><p>Create, track, and receipt customer billing.</p></div><a class="admin-primary" href="{{ route('admin.invoices.create') }}"><i class="fa-solid fa-plus"></i> New invoice</a></div>

<section class="admin-panel">
    <nav class="filter-tabs" aria-label="Invoice status">
        @foreach (['' => 'All', 'unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue'] as $value => $label)<a class="{{ $status === $value ? 'active' : '' }}" href="{{ route('admin.invoices.index', array_filter(['status' => $value])) }}">{{ $label }}</a>@endforeach
    </nav>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Invoice</th><th>Customer</th><th>Dates</th><th>Total</th><th>Balance</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($invoices as $invoice)<tr>
            <td><a class="table-link" href="{{ route('admin.invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td>
            <td><strong>{{ $invoice->customer_name }}</strong><small>{{ $invoice->customer_email ?: $invoice->customer_phone }}</small></td>
            <td>{{ $invoice->issue_date->format('M d, Y') }}<small>@if($invoice->due_date)Due {{ $invoice->due_date->format('M d') }}@endif</small></td>
            <td><strong>KSH {{ number_format($invoice->total, 2) }}</strong></td>
            <td>KSH {{ number_format(max(0, $invoice->total - ($invoice->receipts_sum_amount ?? 0)), 2) }}</td>
            <td><span class="status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td>
            <td><a class="icon-action" href="{{ route('admin.invoices.edit', $invoice) }}" aria-label="Edit invoice"><i class="fa-solid fa-pen-to-square"></i></a></td>
        </tr>@empty<tr><td colspan="7" class="empty-row">No invoices found.</td></tr>@endforelse
    </tbody></table></div>
    @if ($invoices->hasPages())<div class="admin-pagination">@if($invoices->onFirstPage())<span>Previous</span>@else<a href="{{ $invoices->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $invoices->currentPage() }} of {{ $invoices->lastPage() }}</small> @if($invoices->hasMorePages())<a href="{{ $invoices->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

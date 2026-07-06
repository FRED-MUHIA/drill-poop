@extends('layouts.admin')
@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
<div class="admin-heading">
    <div><h2>Customer directory</h2><p>Manage your customer records for invoicing.</p></div>
    <a class="admin-primary" href="{{ route('admin.customers.create') }}"><i class="fa-solid fa-plus"></i> Add customer</a>
</div>

<section class="admin-panel">
    <form class="admin-toolbar" method="GET">
        <label><i class="fa-solid fa-magnifying-glass"></i><input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, phone or company"></label>
        <button type="submit">Search</button>
        @if ($search)<a href="{{ route('admin.customers.index') }}">Clear</a>@endif
    </form>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Name</th><th>Company</th><th>Email / Phone</th><th>Invoices</th><th></th></tr></thead><tbody>
        @forelse ($customers as $customer)
            <tr>
                <td><strong>{{ $customer->name }}</strong></td>
                <td>{{ $customer->company ?? '—' }}</td>
                <td><small>{{ $customer->email ?: '—' }}</small><small>{{ $customer->phone ?: '' }}</small></td>
                <td>{{ $customer->invoices_count ?? 0 }}</td>
                <td><div class="table-actions"><a href="{{ route('admin.customers.edit', $customer) }}" aria-label="Edit {{ $customer->name }}"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Remove this customer?')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $customer->name }}"><i class="fa-solid fa-trash"></i></button></form></div></td>
            </tr>
        @empty<tr><td colspan="5" class="empty-row">No customers found.</td></tr>@endforelse
    </tbody></table></div>
    @if ($customers->hasPages())<div class="admin-pagination">@if($customers->onFirstPage())<span>Previous</span>@else<a href="{{ $customers->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}</small> @if($customers->hasMorePages())<a href="{{ $customers->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="admin-heading">
    <div><h2>Business overview</h2><p>Products, customer billing, and payments at a glance.</p></div>
    <div class="heading-actions"><a class="admin-secondary" href="{{ route('admin.products.create') }}"><i class="fa-solid fa-plus"></i> Product</a><a class="admin-primary" href="{{ route('admin.invoices.create') }}"><i class="fa-solid fa-plus"></i> New invoice</a></div>
</div>

<section class="stat-grid">
    <article class="admin-stat teal"><span><i class="fa-solid fa-box-open"></i></span><div><small>Products</small><strong>{{ number_format($stats['products']) }}</strong><a href="{{ route('admin.products.index') }}">Manage stock</a></div></article>
    <article class="admin-stat mint"><span><i class="fa-solid fa-triangle-exclamation"></i></span><div><small>Low stock</small><strong>{{ number_format($stats['low_stock']) }}</strong><a href="{{ route('admin.products.index') }}">Review products</a></div></article>
    <article class="admin-stat blue"><span><i class="fa-solid fa-file-circle-exclamation"></i></span><div><small>Open invoices</small><strong>{{ number_format($stats['unpaid_invoices']) }}</strong><a href="{{ route('admin.invoices.index', ['status' => 'unpaid']) }}">View invoices</a></div></article>
    <article class="admin-stat green"><span><i class="fa-solid fa-money-bill-transfer"></i></span><div><small>Payments received</small><strong>KSH {{ number_format($stats['revenue'], 2) }}</strong><a href="{{ route('admin.receipts.index') }}">View receipts</a></div></article>
</section>

<div class="dashboard-grid">
    <section class="admin-panel">
        <div class="panel-head"><div><h3>Recent invoices</h3><p>Latest customer billing activity</p></div><a href="{{ route('admin.invoices.index') }}">View all</a></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
            @forelse ($recentInvoices as $invoice)<tr><td><a class="table-link" href="{{ route('admin.invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a><small>{{ $invoice->issue_date->format('M d, Y') }}</small></td><td>{{ $invoice->customer_name }}</td><td>KSH {{ number_format($invoice->total, 2) }}</td><td><span class="status {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td></tr>
            @empty<tr><td colspan="4" class="empty-row">No invoices yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="admin-panel">
        <div class="panel-head"><div><h3>Recent receipts</h3><p>Latest recorded payments</p></div><a href="{{ route('admin.receipts.create') }}">Record payment</a></div>
        <div class="receipt-list">
            @forelse ($recentReceipts as $receipt)<a href="{{ route('admin.receipts.show', $receipt) }}"><span><i class="fa-solid fa-receipt"></i></span><div><strong>{{ $receipt->receipt_number }}</strong><small>{{ $receipt->invoice->customer_name }} · {{ $receipt->receipt_date->format('M d') }}</small></div><b>KSH {{ number_format($receipt->amount, 2) }}</b></a>
            @empty<div class="empty-card">No receipts recorded yet.</div>@endforelse
        </div>
    </section>
</div>
@endsection

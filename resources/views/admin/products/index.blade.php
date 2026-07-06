@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<div class="admin-heading">
    <div><h2>Product catalogue</h2><p>Manage the products visible in the Drillpop shop.</p></div>
    <a class="admin-primary" href="{{ route('admin.products.create') }}"><i class="fa-solid fa-plus"></i> Add product</a>
</div>

<section class="admin-panel">
    <form class="admin-toolbar" method="GET">
        <label><i class="fa-solid fa-magnifying-glass"></i><input type="search" name="q" value="{{ $search }}" placeholder="Search name, SKU or category"></label>
        <button type="submit">Search</button>
        @if ($search)<a href="{{ route('admin.products.index') }}">Clear</a>@endif
    </form>
    <div class="admin-table-wrap"><table class="admin-table product-admin-table"><thead><tr><th>Product</th><th>SKU</th><th>Price</th><th>Stock</th><th>Visibility</th><th></th></tr></thead><tbody>
        @forelse ($products as $product)
            <tr>
                <td><div class="table-product"><img src="{{ $product->image_src }}" alt=""><div><strong>{{ $product->name }}</strong><small>{{ $product->category }}</small></div></div></td>
                <td>{{ $product->sku }}</td>
                <td><strong>KSH {{ number_format($product->price, 2) }}</strong>@if($product->old_price)<small><s>KSH {{ number_format($product->old_price, 2) }}</s></small>@endif</td>
                <td><span class="stock {{ $product->stock <= 5 ? 'low' : '' }}">{{ $product->stock }} units</span></td>
                <td><span class="status {{ $product->is_active ? 'paid' : 'draft' }}">{{ $product->is_active ? 'Published' : 'Hidden' }}</span></td>
                <td><div class="table-actions"><a href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Remove this product?')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $product->name }}"><i class="fa-solid fa-trash"></i></button></form></div></td>
            </tr>
        @empty<tr><td colspan="6" class="empty-row">No products found. Add your first product to get started.</td></tr>@endforelse
    </tbody></table></div>
    @if ($products->hasPages())<div class="admin-pagination">@if($products->onFirstPage())<span>Previous</span>@else<a href="{{ $products->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</small> @if($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

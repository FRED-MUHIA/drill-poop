@extends('layouts.admin')
@section('title', 'Services')
@section('page-title', 'Services')

@section('content')
<div class="admin-heading">
    <div><h2>Service catalogue</h2><p>Services shown on the homepage and services page.</p></div>
    <a class="admin-primary" href="{{ route('admin.services.create') }}"><i class="fa-solid fa-plus"></i> Add service</a>
</div>

<section class="admin-panel">
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Service</th><th>Slug</th><th>Featured</th><th>Order</th><th></th></tr></thead><tbody>
        @forelse ($services as $service)
            <tr>
                <td><div class="table-product"><i class="{{ $service->icon }}" style="font-size:1.5rem;width:2rem;text-align:center"></i><div><strong>{{ $service->name }}</strong><small>{{ Str::limit($service->short_description, 60) }}</small></div></div></td>
                <td>{{ $service->slug }}</td>
                <td><span class="status {{ $service->is_featured ? 'paid' : 'draft' }}">{{ $service->is_featured ? 'Yes' : 'No' }}</span></td>
                <td>{{ $service->sort_order }}</td>
                <td><div class="table-actions"><a href="{{ route('admin.services.edit', $service) }}" aria-label="Edit {{ $service->name }}"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Remove this service?')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $service->name }}"><i class="fa-solid fa-trash"></i></button></form></div></td>
            </tr>
        @empty<tr><td colspan="5" class="empty-row">No services yet.</td></tr>@endforelse
    </tbody></table></div>
    @if ($services->hasPages())<div class="admin-pagination">@if($services->onFirstPage())<span>Previous</span>@else<a href="{{ $services->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $services->currentPage() }} of {{ $services->lastPage() }}</small> @if($services->hasMorePages())<a href="{{ $services->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

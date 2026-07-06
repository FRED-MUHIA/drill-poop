@extends('layouts.admin')
@section('title', 'Testimonials')
@section('page-title', 'Testimonials')

@section('content')
<div class="admin-heading">
    <div><h2>Client testimonials</h2><p>Testimonials shown on the homepage.</p></div>
    <a class="admin-primary" href="{{ route('admin.testimonials.create') }}"><i class="fa-solid fa-plus"></i> Add testimonial</a>
</div>

<section class="admin-panel">
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Customer</th><th>Role</th><th>Rating</th><th>Order</th><th></th></tr></thead><tbody>
        @forelse ($testimonials as $testimonial)
            <tr>
                <td><div class="table-product"><div><strong>{{ $testimonial->customer_name }}</strong><small>{{ Str::limit($testimonial->message, 80) }}</small></div></div></td>
                <td>{{ $testimonial->customer_role ?? '—' }}</td>
                <td><span class="status paid">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</span></td>
                <td>{{ $testimonial->sort_order }}</td>
                <td><div class="table-actions"><a href="{{ route('admin.testimonials.edit', $testimonial) }}" aria-label="Edit {{ $testimonial->customer_name }}"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Remove this testimonial?')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $testimonial->customer_name }}"><i class="fa-solid fa-trash"></i></button></form></div></td>
            </tr>
        @empty<tr><td colspan="5" class="empty-row">No testimonials yet.</td></tr>@endforelse
    </tbody></table></div>
    @if ($testimonials->hasPages())<div class="admin-pagination">@if($testimonials->onFirstPage())<span>Previous</span>@else<a href="{{ $testimonials->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $testimonials->currentPage() }} of {{ $testimonials->lastPage() }}</small> @if($testimonials->hasMorePages())<a href="{{ $testimonials->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

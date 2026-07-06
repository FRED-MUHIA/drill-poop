@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')
@section('page-title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<div class="admin-heading">
    <div><h2>{{ $testimonial->exists ? 'Update testimonial' : 'Add a testimonial' }}</h2></div>
    <a class="admin-secondary" href="{{ route('admin.testimonials.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout" method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
    @csrf @if($testimonial->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Testimonial details</h3></div></div>
        <div class="form-grid two">
            <label>Customer name<input type="text" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required></label>
            <label>Role / title<input type="text" name="customer_role" value="{{ old('customer_role', $testimonial->customer_role) }}" placeholder="Homeowner, Property Manager..."></label>
            <label>Rating (1–5)<input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating ?? 5) }}"></label>
            <label>Avatar URL<input type="url" name="avatar_url" value="{{ old('avatar_url', $testimonial->avatar_url) }}" placeholder="https://..."></label>
            <label class="span-two">Testimonial<textarea name="message" rows="5" required>{{ old('message', $testimonial->message) }}</textarea></label>
        </div>
    </section>
    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Display</h3></div></div>
            <label>Sort order<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}"></label>
        </section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $testimonial->exists ? 'Save changes' : 'Create testimonial' }}</button>
    </aside>
</form>
@endsection

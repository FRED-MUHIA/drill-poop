@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Service' : 'Add Service')
@section('page-title', $service->exists ? 'Edit Service' : 'Add Service')

@section('content')
<div class="admin-heading">
    <div><h2>{{ $service->exists ? 'Update service' : 'Create a service' }}</h2><p>Service details appear on the homepage and services page.</p></div>
    <a class="admin-secondary" href="{{ route('admin.services.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout" method="POST" enctype="multipart/form-data" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf @if($service->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Service details</h3></div></div>
        <div class="form-grid two">
            <label class="span-two">Service name<input type="text" name="name" value="{{ old('name', $service->name) }}" required></label>
            <label class="span-two">Short description<input type="text" name="short_description" value="{{ old('short_description', $service->short_description) }}" required></label>
            <label>Icon class<small>e.g. fa-solid fa-video</small><input type="text" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="fa-solid fa-video"></label>
            <label>Image URL or public path<input type="text" name="image_url" value="{{ old('image_url', $service->image_url) }}" placeholder="https://... or /images/services/example.jpg"></label>
            <label class="span-two">Full description<textarea name="description" rows="8">{{ old('description', $service->description) }}</textarea></label>
        </div>
    </section>
    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Service image</h3><p>PNG, JPG or WebP up to 5 MB.</p></div></div>
            <div class="image-preview" id="serviceImagePreview">@if($service->exists && $service->image_src)<img src="{{ $service->image_src }}" alt="Current service image">@else<i class="fa-regular fa-image"></i><span>No image selected</span>@endif</div>
            <label class="file-field"><i class="fa-solid fa-upload"></i><span>Upload image</span><input id="serviceImage" type="file" name="service_image" accept="image/png,image/jpeg,image/webp"></label>
        </section>
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Display</h3></div></div>
            <label class="toggle-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))><span></span><div><strong>Featured</strong><small>Show before other services</small></div></label>
            <label>Sort order<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}"></label>
        </section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $service->exists ? 'Save changes' : 'Create service' }}</button>
    </aside>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('serviceImage')?.addEventListener('change', (event) => {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById('serviceImagePreview');
    preview.innerHTML = '';
    const image = document.createElement('img');
    image.src = URL.createObjectURL(file);
    image.alt = 'Selected service image';
    preview.appendChild(image);
});
</script>
@endpush

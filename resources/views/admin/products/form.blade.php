@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('page-title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
<div class="admin-heading">
    <div><h2>{{ $product->exists ? 'Update product' : 'Create a new product' }}</h2><p>Product changes are reflected in the public shop immediately.</p></div>
    <a class="admin-secondary" href="{{ route('admin.products.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf @if($product->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Product details</h3><p>The information customers see in the shop.</p></div></div>
        <div class="form-grid two">
            <label class="span-two">Product name<input type="text" name="name" value="{{ old('name', $product->name) }}" required></label>
            <label>SKU<input type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="DP-TOOL-001" required></label>
            <label>Category<input type="text" name="category" value="{{ old('category', $product->category) }}" placeholder="Starlink Installation" required></label>
            <label>Price (KSH)<input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required></label>
            <label>Previous price (KSH)<input type="number" step="0.01" min="0" name="old_price" value="{{ old('old_price', $product->old_price) }}"></label>
            <label>Stock quantity<input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></label>
            <label>Badge<input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="New, Best seller..."></label>
            <label class="span-two">Description<textarea name="description" rows="5" required>{{ old('description', $product->description) }}</textarea></label>
            <label class="span-two">Features <small>Enter one feature per line.</small><textarea name="features_text" rows="5">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea></label>
        </div>
    </section>

    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Product image</h3><p>PNG, JPG or WebP up to 5 MB.</p></div></div>
            <div class="image-preview" id="imagePreview">@if($product->exists)<img src="{{ $product->image_src }}" alt="Current product image">@else<i class="fa-regular fa-image"></i><span>No image selected</span>@endif</div>
            <label class="file-field"><i class="fa-solid fa-upload"></i><span>Upload image</span><input id="productImage" type="file" name="product_image" accept="image/png,image/jpeg,image/webp"></label>
            <label>Or image URL<input type="url" name="image_url" value="{{ old('image_url', str_starts_with($product->image_url ?? '', 'http') ? $product->image_url : '') }}" placeholder="https://..."></label>
        </section>
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Publishing</h3></div></div>
            <label class="toggle-field"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))><span></span><div><strong>Published</strong><small>Visible in the public shop</small></div></label>
            <label class="toggle-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))><span></span><div><strong>Featured</strong><small>Show before standard products</small></div></label>
            <div class="form-grid two compact"><label>Rating<input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $product->rating ?? 5) }}"></label><label>Review count<input type="number" min="0" name="reviews" value="{{ old('reviews', $product->reviews ?? 0) }}"></label></div>
        </section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $product->exists ? 'Save changes' : 'Publish product' }}</button>
    </aside>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('productImage')?.addEventListener('change', (event) => {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    const image = document.createElement('img');
    image.src = URL.createObjectURL(file);
    image.alt = 'Selected product image';
    preview.appendChild(image);
});
</script>
@endpush

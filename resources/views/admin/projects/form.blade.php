@extends('layouts.admin')
@section('title', $project->exists ? 'Edit Project' : 'Add Project')
@section('page-title', $project->exists ? 'Edit Project' : 'Add Project')

@section('content')
<div class="admin-heading">
    <div><h2>{{ $project->exists ? 'Update project' : 'Add a project' }}</h2></div>
    <a class="admin-secondary" href="{{ route('admin.projects.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout" method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
    @csrf @if($project->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Project details</h3></div></div>
        <div class="form-grid two">
            <label class="span-two">Title<input type="text" name="title" value="{{ old('title', $project->title) }}" required></label>
            <label>Location / category label<input type="text" name="location" value="{{ old('location', $project->location) }}" placeholder="TV Mounting"></label>
            <label>Completed date<input type="date" name="completed_at" value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}"></label>
            <label class="span-two">Summary<textarea name="summary" rows="5">{{ old('summary', $project->summary) }}</textarea></label>
            <label>Budget ($)<input type="number" step="0.01" min="0" name="budget" value="{{ old('budget', $project->budget) }}"></label>
        </div>
    </section>
    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Project image</h3><p>PNG, JPG or WebP up to 5 MB.</p></div></div>
            <div class="image-preview" id="projectImagePreview">@if($project->exists && $project->image_src)<img src="{{ $project->image_src }}" alt="Current project image">@else<i class="fa-regular fa-image"></i><span>No image selected</span>@endif</div>
            <label class="file-field"><i class="fa-solid fa-upload"></i><span>Upload image</span><input id="projectImage" type="file" name="project_image" accept="image/png,image/jpeg,image/webp"></label>
            <label>Or image URL / public path<input type="text" name="image_url" value="{{ old('image_url', $project->image_url) }}" placeholder="https://... or /images/projects/example.jpg"></label>
        </section>
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Display</h3></div></div>
            <label class="toggle-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))><span></span><div><strong>Featured</strong><small>Show before other projects</small></div></label>
            <label>Sort order<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}"></label>
        </section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $project->exists ? 'Save changes' : 'Create project' }}</button>
    </aside>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('projectImage')?.addEventListener('change', (event) => {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById('projectImagePreview');
    preview.innerHTML = '';
    const image = document.createElement('img');
    image.src = URL.createObjectURL(file);
    image.alt = 'Selected project image';
    preview.appendChild(image);
});
</script>
@endpush

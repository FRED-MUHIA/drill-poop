@extends('layouts.admin')
@section('title', $project->exists ? 'Edit Project' : 'Add Project')
@section('page-title', $project->exists ? 'Edit Project' : 'Add Project')

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '.tinymce-editor',
            plugins: 'lists link image',
            toolbar: 'undo redo | bold italic | bullist numlist | link image',
            menubar: false,
            branding: false,
            promotion: false,
            height: 300,
        });
    }
});
</script>
@endpush

@section('content')
<div class="admin-heading">
    <div><h2>{{ $project->exists ? 'Update project' : 'Add a project' }}</h2></div>
    <a class="admin-secondary" href="{{ route('admin.projects.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout" method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
    @csrf @if($project->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="panel-head"><div><h3>Project details</h3></div></div>
        <div class="form-grid two">
            <label class="span-two">Title<input type="text" name="title" value="{{ old('title', $project->title) }}" required></label>
            <label>Location<input type="text" name="location" value="{{ old('location', $project->location) }}" placeholder="City, State"></label>
            <label>Completed date<input type="date" name="completed_at" value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}"></label>
            <label class="span-two">Summary<textarea class="tinymce-editor" name="summary" rows="5">{{ old('summary', $project->summary) }}</textarea></label>
            <label class="span-two">Image URL<input type="url" name="image_url" value="{{ old('image_url', $project->image_url) }}" placeholder="https://..."></label>
            <label>Budget ($)<input type="number" step="0.01" min="0" name="budget" value="{{ old('budget', $project->budget) }}"></label>
        </div>
    </section>
    <aside class="form-side">
        <section class="admin-panel form-panel">
            <div class="panel-head"><div><h3>Display</h3></div></div>
            <label class="toggle-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))><span></span><div><strong>Featured</strong><small>Show before other projects</small></div></label>
            <label>Sort order<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}"></label>
        </section>
        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $project->exists ? 'Save changes' : 'Create project' }}</button>
    </aside>
</form>
@endsection

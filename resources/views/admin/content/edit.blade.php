@extends('layouts.admin')
@section('title', "Edit — ".ucfirst($page))
@section('page-title', "Website Content — ".ucfirst($page))

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editors = document.querySelectorAll('.tinymce-editor');
    if (editors.length && typeof tinymce !== 'undefined') {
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

    document.querySelectorAll('.image-block').forEach(block => {
        const fileInput = block.querySelector('.image-file-input');
        const urlInput = block.querySelector('.image-url-input');
        const preview = block.querySelector('.image-preview');
        if (fileInput) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files?.[0];
                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
                    reader.readAsDataURL(file);
                    if (urlInput) urlInput.value = '';
                }
            });
        }
        if (urlInput) {
            urlInput.addEventListener('input', () => {
                if (urlInput.value && fileInput) fileInput.value = '';
            });
        }
    });
});
</script>
@endpush

@section('content')
<div class="admin-heading">
    <div><h2>{{ ucfirst($page) }}</h2><p>Update the text and media shown on this page.</p></div>
    <a class="admin-secondary" href="{{ route('admin.content.index') }}"><i class="fa-solid fa-arrow-left"></i> All pages</a>
</div>

<form method="POST" action="{{ route('admin.content.update', $page) }}" enctype="multipart/form-data">
    @csrf
    <div class="admin-form-layout single-col">
        @foreach ($blocks as $block)
            <section class="admin-panel form-panel">
                <div class="panel-head">
                    <div>
                        <h3>{{ $block->label }}</h3>
                        <p><code>{{ $block->key }}</code> &middot; {{ $block->type }}</p>
                    </div>
                    <label class="toggle-field" style="margin:0">
                        <input type="hidden" name="blocks[{{ $block->id }}][is_active]" value="0">
                        <input type="checkbox" name="blocks[{{ $block->id }}][is_active]" value="1" @checked($block->is_active)>
                        <span></span>
                    </label>
                </div>

                @switch($block->type)
                    @case('image')
                        <div class="image-block">
                            @if($block->value)
                                <img class="image-preview" src="{{ Storage::url($block->value) }}" alt="" style="max-width:200px;display:block;margin:0 20px .5rem;border-radius:6px">
                            @else
                                <img class="image-preview" src="" alt="" style="display:none;max-width:200px;margin:0 20px .5rem;border-radius:6px">
                            @endif
                            <label class="file-field" style="margin:0 20px 10px">
                                <i class="fa-solid fa-upload"></i><span>Upload image</span>
                                <input class="image-file-input" type="file" name="blocks[{{ $block->id }}][file]" accept="image/png,image/jpeg,image/webp,image/svg+xml,image/x-icon,image/vnd.microsoft.icon">
                            </label>
                            <div style="padding:0 20px;margin-bottom:10px">
                                <small style="color:var(--muted)">Or paste an image URL:</small>
                                <input class="image-url-input" type="url" name="blocks[{{ $block->id }}][value]" value="{{ old("blocks.{$block->id}.value", $block->value) }}" placeholder="https://...">
                            </div>
                            @if($block->value)
                                <label class="toggle-field" style="margin:0 20px;padding:10px 0 0">
                                    <input type="checkbox" name="blocks[{{ $block->id }}][remove_image]" value="1">
                                    <span></span>
                                    <div><strong style="color:#c62828;font-size:12px">Remove this image</strong></div>
                                </label>
                            @endif
                        </div>
                        @break
                    @case('textarea')
                        <textarea class="tinymce-editor" name="blocks[{{ $block->id }}][value]" rows="4" style="margin:0 20px">{{ old("blocks.{$block->id}.value", $block->value) }}</textarea>
                        @break
                    @case('html')
                        <textarea class="tinymce-editor" name="blocks[{{ $block->id }}][value]" rows="8" style="margin:0 20px">{{ old("blocks.{$block->id}.value", $block->value) }}</textarea>
                        @break
                    @default
                        <div style="padding:0 20px">
                            <input type="text" name="blocks[{{ $block->id }}][value]" value="{{ old("blocks.{$block->id}.value", $block->value) }}">
                        </div>
                @endswitch
            </section>
        @endforeach

        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save all changes</button>
    </div>
</form>
@endsection

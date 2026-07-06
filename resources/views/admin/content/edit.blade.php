@extends('layouts.admin')
@section('title', "Edit — ".ucfirst($page))
@section('page-title', "Website Content — ".ucfirst($page))

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    @if(config('app.env') !== 'production' || true)
    const loaded = document.querySelectorAll('.tinymce-editor');
    if (loaded.length && typeof tinymce !== 'undefined') {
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
    @endif
});
</script>
@endpush

@section('content')
<div class="admin-heading">
    <div><h2>{{ ucfirst($page) }}</h2><p>Update the text and media shown on this page.</p></div>
    <a class="admin-secondary" href="{{ route('admin.content.index') }}"><i class="fa-solid fa-arrow-left"></i> All pages</a>
</div>

<form method="POST" action="{{ route('admin.content.update', $page) }}">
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
                    @case('textarea')
                        <textarea class="tinymce-editor" name="blocks[{{ $block->id }}][value]" rows="4">{{ old("blocks.{$block->id}.value", $block->value) }}</textarea>
                        @break
                    @case('html')
                        <textarea class="tinymce-editor" name="blocks[{{ $block->id }}][value]" rows="8">{{ old("blocks.{$block->id}.value", $block->value) }}</textarea>
                        @break
                    @case('image')
                        @if($block->value)<img src="{{ $block->value }}" alt="" style="max-width:200px;display:block;margin-bottom:.5rem;border-radius:6px">@endif
                        <input type="url" name="blocks[{{ $block->id }}][value]" value="{{ old("blocks.{$block->id}.value", $block->value) }}" placeholder="https://...">
                        @break
                    @default
                        <input type="text" name="blocks[{{ $block->id }}][value]" value="{{ old("blocks.{$block->id}.value", $block->value) }}">
                @endswitch
            </section>
        @endforeach

        <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save all changes</button>
    </div>
</form>
@endsection

@extends('layouts.admin')
@section('title', "Edit — ".ucfirst($page))
@section('page-title', "Page Builder — ".ucfirst($page))

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-builder-form]');
    const search = document.querySelector('[data-builder-search]');
    const fieldCount = document.querySelector('[data-visible-fields]');
    const dirtyBadge = document.querySelector('[data-dirty-badge]');
    const previewFrame = document.querySelector('[data-page-preview]');
    const refreshPreview = document.querySelector('[data-refresh-preview]');
    const mobilePreview = document.querySelector('[data-mobile-preview]');
    const desktopPreview = document.querySelector('[data-desktop-preview]');

    const updateCounts = () => {
        const term = (search?.value || '').trim().toLowerCase();
        let visible = 0;

        document.querySelectorAll('[data-builder-field]').forEach(field => {
            const match = !term || field.dataset.searchText.includes(term);
            field.hidden = !match;
            if (match) visible++;
        });

        document.querySelectorAll('[data-builder-section]').forEach(section => {
            const hasVisibleField = [...section.querySelectorAll('[data-builder-field]')].some(field => !field.hidden);
            section.hidden = !hasVisibleField;
        });

        if (fieldCount) fieldCount.textContent = visible;
    };

    search?.addEventListener('input', updateCounts);
    updateCounts();

    form?.addEventListener('input', () => {
        if (dirtyBadge) dirtyBadge.hidden = false;
    });

    refreshPreview?.addEventListener('click', () => {
        if (!previewFrame) return;
        const separator = previewFrame.src.includes('?') ? '&' : '?';
        previewFrame.src = previewFrame.src.split('&builder_refresh=')[0].split('?builder_refresh=')[0] + separator + 'builder_refresh=' + Date.now();
    });

    mobilePreview?.addEventListener('click', () => {
        previewFrame?.classList.add('mobile');
        mobilePreview.classList.add('active');
        desktopPreview?.classList.remove('active');
    });

    desktopPreview?.addEventListener('click', () => {
        previewFrame?.classList.remove('mobile');
        desktopPreview.classList.add('active');
        mobilePreview?.classList.remove('active');
    });

    document.querySelectorAll('[data-media-block]').forEach(block => {
        const fileInput = block.querySelector('[data-media-file]');
        const sourceInput = block.querySelector('[data-media-source]');
        const preview = block.querySelector('[data-media-preview]');
        const previewImage = preview?.querySelector('img');
        const emptyState = preview?.querySelector('span');

        const setPreview = src => {
            if (!preview || !previewImage || !emptyState) return;
            if (src) {
                previewImage.src = src;
                previewImage.hidden = false;
                emptyState.hidden = true;
            } else {
                previewImage.hidden = true;
                emptyState.hidden = false;
            }
        };

        fileInput?.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;

            setPreview(URL.createObjectURL(file));
            if (sourceInput) sourceInput.value = '';
            if (dirtyBadge) dirtyBadge.hidden = false;
        });

        sourceInput?.addEventListener('input', () => {
            if (sourceInput.value && fileInput) fileInput.value = '';
        });
    });

    document.querySelectorAll('[data-count-field]').forEach(input => {
        const counter = input.closest('[data-builder-field]')?.querySelector('[data-char-count]');
        const updateCounter = () => {
            if (counter) counter.textContent = input.value.length;
        };

        input.addEventListener('input', updateCounter);
        updateCounter();
    });
});
</script>
@endpush

@section('content')
<div class="admin-heading builder-heading" id="top">
    <div>
        <h2>{{ ucfirst($page) }}</h2>
        <p>Edit page copy, media, links, visibility, and preview the public page in one workspace.</p>
    </div>
    <div class="heading-actions">
        @if($previewUrl)
            <a class="admin-secondary" href="{{ $previewUrl }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View page</a>
        @endif
        <a class="admin-secondary" href="{{ route('admin.content.index') }}"><i class="fa-solid fa-arrow-left"></i> All pages</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.content.update', $page) }}" enctype="multipart/form-data" data-builder-form>
    @csrf

    <div class="page-builder">
        <aside class="builder-sidebar admin-panel">
            <div class="builder-sidebar-head">
                <span class="builder-eyebrow">Builder</span>
                <strong>{{ $blocks->count() }} editable fields</strong>
                <small><span data-visible-fields>{{ $blocks->count() }}</span> visible now</small>
            </div>

            <label class="builder-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" placeholder="Search fields" data-builder-search>
            </label>

            <nav class="builder-sections" aria-label="Page sections">
                @foreach($sections as $section => $sectionBlocks)
                    <a href="#section-{{ Str::slug($section) }}">
                        <span>{{ $section }}</span>
                        <small>{{ $sectionBlocks->count() }}</small>
                    </a>
                @endforeach
            </nav>

            <div class="builder-save-panel">
                <span class="builder-dirty" data-dirty-badge hidden><i class="fa-solid fa-circle"></i> Unsaved changes</span>
                <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save all changes</button>
            </div>
        </aside>

        <div class="builder-editor">
            @foreach ($sections as $section => $sectionBlocks)
                <section class="admin-panel builder-section" id="section-{{ Str::slug($section) }}" data-builder-section>
                    <div class="panel-head builder-section-head">
                        <div>
                            <span>{{ $sectionBlocks->count() }} {{ Str::plural('field', $sectionBlocks->count()) }}</span>
                            <h3>{{ $section }}</h3>
                        </div>
                        <a href="#top"><i class="fa-solid fa-arrow-up"></i></a>
                    </div>

                    <div class="builder-field-grid">
                        @foreach ($sectionBlocks as $block)
                            @php
                                $fieldValue = old("blocks.{$block->id}.value", $block->value);
                                $searchText = Str::lower($block->label.' '.$block->key.' '.$block->type.' '.$section);
                            @endphp

                            <article class="builder-field {{ $block->builder_input === 'textarea' ? 'wide' : '' }} {{ $block->builder_is_media ? 'media' : '' }}"
                                data-builder-field
                                data-search-text="{{ $searchText }}">
                                <div class="builder-field-head">
                                    <div>
                                        <h4>{{ $block->builder_short_label }}</h4>
                                        <p><code>{{ $block->key }}</code> · {{ $block->builder_input }}</p>
                                    </div>
                                    <label class="toggle-field compact-toggle" title="Show or hide this content">
                                        <input type="hidden" name="blocks[{{ $block->id }}][is_active]" value="0">
                                        <input type="checkbox" name="blocks[{{ $block->id }}][is_active]" value="1" @checked($block->is_active)>
                                        <span></span>
                                    </label>
                                </div>

                                @if($block->builder_is_media)
                                    <div class="builder-media" data-media-block>
                                        <div class="builder-media-preview" data-media-preview>
                                            <img src="{{ $block->builder_preview_url }}" alt="" {{ ! $block->builder_preview_url ? 'hidden' : '' }}>
                                            <span {{ $block->builder_preview_url ? 'hidden' : '' }}><i class="fa-regular fa-image"></i> No media selected</span>
                                        </div>

                                        <label class="builder-input-label">
                                            <span>Image URL or public path</span>
                                            <input type="text" name="blocks[{{ $block->id }}][value]" value="{{ $fieldValue }}" placeholder="https://... or images/slides/example.png" data-media-source data-count-field>
                                        </label>

                                        <div class="builder-media-actions">
                                            <label class="file-field builder-file-field">
                                                <i class="fa-solid fa-upload"></i><span>Upload</span>
                                                <input type="file" name="blocks[{{ $block->id }}][file]" accept="image/png,image/jpeg,image/webp,image/svg+xml,image/x-icon,image/vnd.microsoft.icon" data-media-file>
                                            </label>
                                            @if($block->value)
                                                <label class="builder-remove-media">
                                                    <input type="checkbox" name="blocks[{{ $block->id }}][remove_image]" value="1">
                                                    <span>Remove</span>
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                @elseif($block->builder_input === 'textarea')
                                    <label class="builder-input-label">
                                        <span>Content</span>
                                        <textarea name="blocks[{{ $block->id }}][value]" rows="{{ $block->type === 'html' ? 8 : 4 }}" data-count-field>{{ $fieldValue }}</textarea>
                                    </label>
                                @else
                                    <label class="builder-input-label">
                                        <span>{{ $block->builder_input === 'url' ? 'Link or path' : 'Content' }}</span>
                                        <input type="{{ in_array($block->builder_input, ['email', 'tel'], true) ? $block->builder_input : 'text' }}"
                                            name="blocks[{{ $block->id }}][value]"
                                            value="{{ $fieldValue }}"
                                            data-count-field>
                                    </label>
                                @endif

                                <div class="builder-field-foot">
                                    <span><i class="fa-solid fa-font"></i> <b data-char-count>0</b> chars</span>
                                    <span>{{ $block->type }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <aside class="builder-preview admin-panel">
            <div class="builder-preview-head">
                <div>
                    <span class="builder-eyebrow">Preview</span>
                    <strong>{{ ucfirst($page) }} page</strong>
                </div>
                @if($previewUrl)
                    <button class="icon-action" type="button" data-refresh-preview aria-label="Refresh preview"><i class="fa-solid fa-rotate-right"></i></button>
                @endif
            </div>

            @if($previewUrl)
                <div class="builder-preview-tools">
                    <button type="button" class="active" data-desktop-preview><i class="fa-solid fa-display"></i></button>
                    <button type="button" data-mobile-preview><i class="fa-solid fa-mobile-screen"></i></button>
                </div>
                <div class="builder-preview-frame">
                    <iframe src="{{ $previewUrl }}" title="{{ ucfirst($page) }} page preview" data-page-preview></iframe>
                </div>
            @else
                <div class="builder-preview-empty">
                    <i class="fa-solid fa-sliders"></i>
                    <p>This content is shared across the website, so it does not have one dedicated page preview.</p>
                </div>
            @endif
        </aside>
    </div>
</form>
@endsection

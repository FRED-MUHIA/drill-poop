@extends('layouts.admin')
@section('title', "Edit — ".ucfirst($page))
@section('page-title', "Page Builder — ".ucfirst($page))

@push('styles')
<style>
    .admin-main:has(.builder-studio){padding:0;background:#eef3f6}.builder-studio{min-height:calc(100vh - 82px);padding:26px}.builder-top{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:18px;align-items:end;margin-bottom:18px}.builder-top h2{margin:0;color:#0e3455;font-size:28px}.builder-top p{max-width:720px;margin:8px 0 0;color:#607485;font-size:13px;line-height:1.5}.builder-top-actions{display:flex;gap:10px}.builder-top-actions a{min-height:42px}.builder-workbench{display:grid;grid-template-columns:280px minmax(0,1fr) 390px;gap:18px;align-items:start}.builder-command,.builder-canvas,.builder-live{border:1px solid #dce6ec;border-radius:8px;background:#fff;box-shadow:0 18px 45px rgba(14,52,85,.08)}.builder-command{position:sticky;top:98px;overflow:hidden}.builder-command-head{padding:18px;border-bottom:1px solid #e5edf2}.builder-command-title{display:flex;align-items:center;gap:12px}.builder-command-title>span{width:42px;height:42px;display:grid;place-items:center;border-radius:8px;background:#e3f8f4;color:#118e8e}.builder-command-title strong{display:block;font-size:15px}.builder-command-title small{display:block;margin-top:3px;color:#6c7f8e;font-size:10px}.builder-metrics{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:16px}.builder-metrics span{padding:10px;border-radius:7px;background:#f4f8fa}.builder-metrics b,.builder-metrics small{display:block}.builder-metrics b{font-size:18px;color:#0d3a5f}.builder-metrics small{margin-top:2px;color:#738695;font-size:9px;text-transform:uppercase}.builder-search{height:44px;display:flex;align-items:center;gap:9px;margin:14px;padding:0 12px;border:1px solid #d8e3ea;border-radius:8px;background:#f8fbfc;color:#7a8b98}.builder-search input{width:100%;border:0;outline:0;background:transparent;color:#183b57;font-size:13px}.builder-section-tabs{display:grid;gap:7px;max-height:43vh;overflow:auto;padding:0 14px 14px}.builder-section-tabs a{display:flex;align-items:center;justify-content:space-between;gap:10px;min-height:38px;padding:0 11px;border:1px solid transparent;border-radius:7px;color:#425b6f;font-size:12px;font-weight:700}.builder-section-tabs a:hover{border-color:#c7eeee;background:#eefbfa;color:#118e8e}.builder-section-tabs small{min-width:24px;height:22px;display:grid;place-items:center;border-radius:99px;background:#eaf0f4;color:#637584;font-size:9px}.builder-save-panel{display:grid;gap:10px;padding:14px;border-top:1px solid #e5edf2;background:#fbfdfe}.builder-dirty{display:flex;align-items:center;gap:7px;color:#a66d0a;font-size:11px;font-weight:700}.builder-dirty i{font-size:7px}.builder-editor{display:grid;gap:16px}.builder-section{overflow:hidden;border:1px solid #dce6ec;border-radius:8px;background:#fff;box-shadow:0 12px 30px rgba(14,52,85,.06);scroll-margin-top:98px}.builder-section-head{min-height:66px;padding:16px 18px;border-bottom:1px solid #e5edf2;background:linear-gradient(180deg,#fff,#f9fcfd)}.builder-section-head span{display:block;margin-bottom:3px;color:#718392;font-size:9px;font-weight:700;text-transform:uppercase}.builder-section-head h3{font-size:17px}.builder-section-head a{width:34px;height:34px;display:grid;place-items:center;border:1px solid #dce6ec;border-radius:7px;color:#178f90}.builder-field-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:14px}.builder-field{display:grid;gap:12px;min-width:0;padding:14px;border:1px solid #e0e9ef;border-radius:8px;background:#fff}.builder-field:hover{border-color:#b8e7e7;box-shadow:0 12px 26px rgba(16,63,120,.07)}.builder-field.wide,.builder-field.media{grid-column:1/-1}.builder-field-head{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:start}.builder-field h4{margin:0;color:#123b5d;font-size:14px}.builder-field-tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:7px}.builder-field-tags>span,.builder-meta summary{padding:4px 7px;border-radius:99px;background:#edf4f7;color:#617384;font-size:9px;font-weight:700;text-transform:uppercase}.builder-meta{position:relative}.builder-meta summary{list-style:none;cursor:pointer}.builder-meta summary::-webkit-details-marker{display:none}.builder-meta div{position:absolute;z-index:5;top:26px;left:0;min-width:240px;padding:9px;border:1px solid #dce6ec;border-radius:7px;background:#fff;box-shadow:0 18px 35px rgba(14,52,85,.14);font-size:10px}.builder-meta code{color:#45687d;white-space:normal}.compact-toggle{width:42px;margin:0!important;padding:0!important;border:0!important}.compact-toggle>span{display:block}.builder-input-label{display:grid;gap:7px;color:#526879;font-size:10px;font-weight:700}.builder-input-label input,.builder-input-label textarea{width:100%;min-width:0;border:1px solid #cedce5;border-radius:7px;background:#fbfdfe;color:#102f4b;outline:none;font-size:14px}.builder-input-label input{height:44px;padding:0 12px}.builder-input-label textarea{min-height:124px;padding:12px;resize:vertical;line-height:1.5}.builder-input-label input:focus,.builder-input-label textarea:focus{border-color:#20b8b8;background:#fff;box-shadow:0 0 0 3px rgba(32,184,184,.13)}.builder-field-foot{display:flex;justify-content:space-between;gap:10px;color:#7d8d99;font-size:10px}.builder-media{display:grid;grid-template-columns:210px minmax(0,1fr);gap:14px;align-items:start}.builder-media-preview{height:150px;display:grid;place-items:center;overflow:hidden;border:1px dashed #bfd0da;border-radius:8px;background:#f6fafb;color:#81909b;font-size:11px;text-align:center}.builder-media-preview img{width:100%;height:100%;object-fit:cover}.builder-media-preview span{display:grid;gap:7px}.builder-media-preview i{font-size:24px}.builder-media-actions{grid-column:2;display:flex;align-items:center;gap:10px}.builder-file-field{width:auto;min-height:38px!important;margin:0!important;padding:0 13px!important;border-radius:7px;font-size:11px}.builder-remove-media{display:flex;align-items:center;gap:7px;color:#c54848;font-size:11px;font-weight:700}.builder-live{position:sticky;top:98px;overflow:hidden}.builder-preview-head{display:flex;align-items:center;justify-content:space-between;padding:16px 16px 13px;border-bottom:1px solid #e5edf2}.builder-preview-head strong{display:block;font-size:14px}.builder-eyebrow{display:block;margin-bottom:4px;color:#14999a;font-size:8px;font-weight:700;letter-spacing:1px;text-transform:uppercase}.builder-preview-tools{display:flex;gap:7px;padding:12px 14px;border-bottom:1px solid #e5edf2;background:#fbfdfe}.builder-preview-tools button{width:36px;height:33px;border:1px solid #dce6ec;border-radius:7px;background:#fff;color:#718392}.builder-preview-tools button.active,.builder-preview-tools button:hover{border-color:#20b8b8;background:#e9faf8;color:#118e8e}.builder-preview-frame{height:620px;padding:12px;background:#eef3f6}.builder-preview-frame iframe{width:100%;height:100%;display:block;margin:auto;border:1px solid #d5e0e7;border-radius:8px;background:#fff}.builder-preview-frame iframe.mobile{width:390px;max-width:100%}.builder-preview-empty{padding:48px 24px;text-align:center;color:#6b7d8c}.builder-preview-empty i{font-size:28px;color:#14999a}.builder-preview-empty p{font-size:12px;line-height:1.6}.admin-primary.save-button{border-radius:7px;color:#07345b}.admin-primary.save-button:hover{color:#fff}@media(max-width:1500px){.builder-workbench{grid-template-columns:260px minmax(0,1fr)}.builder-live{position:static;grid-column:1/-1}.builder-preview-frame{height:520px}}@media(max-width:1180px){.builder-studio{padding:20px}.builder-top{grid-template-columns:1fr}.builder-top-actions{justify-content:flex-start}.builder-workbench{grid-template-columns:1fr}.builder-command{position:static}.builder-command-head{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:14px;align-items:center}.builder-metrics{width:220px;margin-top:0}.builder-section-tabs{display:flex;max-height:none;overflow:auto;padding:0 14px 14px}.builder-section-tabs a{flex:0 0 auto;border-color:#dce6ec;background:#fff}.builder-save-panel{position:sticky;bottom:0;z-index:10;grid-template-columns:1fr auto;align-items:center}.builder-save-panel .save-button{width:auto;min-width:210px}.builder-field-grid{grid-template-columns:1fr}.builder-media{grid-template-columns:180px minmax(0,1fr)}}@media(max-width:720px){.builder-command-head{grid-template-columns:1fr}.builder-metrics{width:auto}.builder-top-actions{width:100%;display:grid;grid-template-columns:1fr 1fr}.builder-field-head{grid-template-columns:1fr}.compact-toggle{justify-self:start}.builder-media{grid-template-columns:1fr}.builder-media-actions{grid-column:auto}.builder-save-panel{grid-template-columns:1fr}.builder-save-panel .save-button{width:100%;min-width:0}.builder-preview-frame{display:none}}
</style>
@endpush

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
<div class="builder-studio" id="top">
    <div class="builder-top">
        <div>
            <h2>{{ ucfirst($page) }} Page</h2>
            <p>Use the section tabs to jump around, edit copy and media in focused cards, then refresh the preview after saving.</p>
        </div>
        <div class="builder-top-actions">
            @if($previewUrl)
                <a class="admin-secondary" href="{{ $previewUrl }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View page</a>
            @endif
            <a class="admin-secondary" href="{{ route('admin.content.index') }}"><i class="fa-solid fa-arrow-left"></i> All pages</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.content.update', $page) }}" enctype="multipart/form-data" novalidate data-builder-form>
        @csrf

        <div class="builder-workbench">
            <aside class="builder-command">
                <div class="builder-command-head">
                    <div class="builder-command-title">
                        <span><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                        <div>
                            <strong>Content Studio</strong>
                            <small>{{ ucfirst($page) }} page controls</small>
                        </div>
                    </div>
                    <div class="builder-metrics">
                        <span><b>{{ $blocks->count() }}</b><small>Total fields</small></span>
                        <span><b data-visible-fields>{{ $blocks->count() }}</b><small>Visible</small></span>
                    </div>
                </div>

                <label class="builder-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" placeholder="Search fields, labels, sections" data-builder-search>
                </label>

                <nav class="builder-section-tabs" aria-label="Page sections">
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
                    <section class="builder-section" id="section-{{ Str::slug($section) }}" data-builder-section>
                        <div class="panel-head builder-section-head">
                            <div>
                                <span>{{ $sectionBlocks->count() }} {{ Str::plural('field', $sectionBlocks->count()) }}</span>
                                <h3>{{ $section }}</h3>
                            </div>
                            <a href="#top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></a>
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
                                            <div class="builder-field-tags">
                                                <span>{{ $block->builder_input }}</span>
                                                <details class="builder-meta">
                                                    <summary>Field key</summary>
                                                    <div><code>{{ $block->key }}</code></div>
                                                </details>
                                            </div>
                                        </div>
                                        <label class="toggle-field compact-toggle" title="{{ $block->builder_input === 'section' ? 'Show or hide this homepage section' : 'Show or hide this content' }}">
                                            <input type="hidden" name="blocks[{{ $block->id }}][is_active]" value="0">
                                            <input type="checkbox" name="blocks[{{ $block->id }}][is_active]" value="1" @checked($block->is_active)>
                                            <span></span>
                                        </label>
                                    </div>

                                    @if($block->builder_input === 'section')
                                        <p class="builder-section-help">Turn this section on or off on the homepage.</p>
                                    @elseif($block->builder_is_media)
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
                                            <span>Text</span>
                                            <textarea name="blocks[{{ $block->id }}][value]" rows="{{ $block->type === 'html' ? 8 : 4 }}" data-count-field>{{ $fieldValue }}</textarea>
                                        </label>
                                    @else
                                        <label class="builder-input-label">
                                            <span>{{ $block->builder_input === 'url' ? 'Link or path' : 'Text' }}</span>
                                            <input type="text"
                                                name="blocks[{{ $block->id }}][value]"
                                                value="{{ $fieldValue }}"
                                                data-count-field>
                                        </label>
                                    @endif

                                    <div class="builder-field-foot">
                                        <span><i class="fa-solid fa-font"></i> <b data-char-count>0</b> characters</span>
                                        <span>{{ $block->is_active ? 'Visible' : 'Hidden' }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <aside class="builder-live">
                <div class="builder-preview-head">
                    <div>
                        <span class="builder-eyebrow">Live Preview</span>
                        <strong>{{ ucfirst($page) }} page</strong>
                    </div>
                    @if($previewUrl)
                        <button class="icon-action" type="button" data-refresh-preview aria-label="Refresh preview"><i class="fa-solid fa-rotate-right"></i></button>
                    @endif
                </div>

                @if($previewUrl)
                    <div class="builder-preview-tools">
                        <button type="button" class="active" data-desktop-preview aria-label="Desktop preview"><i class="fa-solid fa-display"></i></button>
                        <button type="button" data-mobile-preview aria-label="Mobile preview"><i class="fa-solid fa-mobile-screen"></i></button>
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
</div>
@endsection

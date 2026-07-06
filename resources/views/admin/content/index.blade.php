@extends('layouts.admin')
@section('title', 'Website Content')
@section('page-title', 'Website Content')

@section('content')
<div class="admin-heading">
    <div><h2>Edit website content</h2><p>Select a page to edit its text, images, and settings.</p></div>
</div>

@forelse ($pages as $page => $blocks)
    <section class="admin-panel" style="margin-bottom:1.25rem">
        <div class="panel-head">
            <div><h3>{{ ucfirst($page) }}</h3><p>{{ count($blocks) }} editable {{ Str::plural('block', count($blocks)) }}</p></div>
            <a class="admin-secondary" href="{{ route('admin.content.edit', $page) }}"><i class="fa-solid fa-pen"></i> Edit</a>
        </div>
    </section>
@empty
    <div class="admin-panel"><p class="empty-row">No content blocks found.</p></div>
@endforelse
@endsection

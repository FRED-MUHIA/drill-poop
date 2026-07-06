@extends('layouts.admin')
@section('title', 'Projects')
@section('page-title', 'Projects')

@section('content')
<div class="admin-heading">
    <div><h2>Project portfolio</h2><p>Projects displayed on the homepage and projects page.</p></div>
    <a class="admin-primary" href="{{ route('admin.projects.create') }}"><i class="fa-solid fa-plus"></i> Add project</a>
</div>

<section class="admin-panel">
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Project</th><th>Location</th><th>Featured</th><th>Order</th><th></th></tr></thead><tbody>
        @forelse ($projects as $project)
            <tr>
                <td><div class="table-product"><div><strong>{{ $project->title }}</strong><small>{{ Str::limit($project->summary, 80) }}</small></div></div></td>
                <td>{{ $project->location ?? '—' }}</td>
                <td><span class="status {{ $project->is_featured ? 'paid' : 'draft' }}">{{ $project->is_featured ? 'Yes' : 'No' }}</span></td>
                <td>{{ $project->sort_order }}</td>
                <td><div class="table-actions"><a href="{{ route('admin.projects.edit', $project) }}" aria-label="Edit {{ $project->title }}"><i class="fa-solid fa-pen"></i></a><form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Remove this project?')">@csrf @method('DELETE')<button type="submit" aria-label="Delete {{ $project->title }}"><i class="fa-solid fa-trash"></i></button></form></div></td>
            </tr>
        @empty<tr><td colspan="5" class="empty-row">No projects yet.</td></tr>@endforelse
    </tbody></table></div>
    @if ($projects->hasPages())<div class="admin-pagination">@if($projects->onFirstPage())<span>Previous</span>@else<a href="{{ $projects->previousPageUrl() }}">Previous</a>@endif <small>Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</small> @if($projects->hasMorePages())<a href="{{ $projects->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
</section>
@endsection

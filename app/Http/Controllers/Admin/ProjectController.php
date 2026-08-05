<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('is_featured')->paginate(20);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = Project::create($this->validatedData($request));

        return redirect()->route('admin.projects.index')->with('success', "{$project->title} created.");
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validatedData($request, $project));

        return redirect()->route('admin.projects.index')->with('success', "{$project->title} updated.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;

        if ($project->image_url && ! str_starts_with($project->image_url, 'http') && ! str_starts_with($project->image_url, '/')) {
            Storage::disk('public')->delete($project->image_url);
        }

        $project->delete();

        return back()->with('success', "{$title} removed.");
    }

    private function validatedData(Request $request, ?Project $project = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'location' => ['nullable', 'string', 'max:200'],
            'completed_at' => ['nullable', 'date'],
            'summary' => ['required', 'string', 'max:3000'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'project_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $request->integer('sort_order', 0),
        ];

        if ($request->hasFile('project_image')) {
            if ($project?->image_url && ! str_starts_with($project->image_url, 'http') && ! str_starts_with($project->image_url, '/')) {
                Storage::disk('public')->delete($project->image_url);
            }

            $data['image_url'] = $request->file('project_image')->store('projects', 'public');
        } elseif ($project?->image_url && ! str_starts_with($project->image_url, 'http') && ! str_starts_with($project->image_url, '/')) {
            if ($request->filled('image_url')) {
                Storage::disk('public')->delete($project->image_url);
            } else {
                $data['image_url'] = $project->image_url;
            }
        }

        unset($data['project_image']);

        return $data;
    }
}

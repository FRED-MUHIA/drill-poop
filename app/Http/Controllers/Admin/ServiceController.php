<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('sort_order')->orderByDesc('is_featured')->paginate(20);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::create($this->validatedData($request));

        return redirect()->route('admin.services.index')->with('success', "{$service->name} created.");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validatedData($request, $service));

        return redirect()->route('admin.services.index')->with('success', "{$service->name} updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $name = $service->name;

        if ($service->image_url && ! str_starts_with($service->image_url, 'http') && ! str_starts_with($service->image_url, '/')) {
            Storage::disk('public')->delete($service->image_url);
        }

        $service->delete();

        return back()->with('success', "{$name} removed.");
    }

    private function validatedData(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:5000'],
            'icon' => ['nullable', 'string', 'max:80'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'service_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]) + [
            'slug' => $this->uniqueSlug($request->string('name')->toString(), $service),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $request->integer('sort_order', 0),
        ];

        if ($request->hasFile('service_image')) {
            if ($service?->image_url && ! str_starts_with($service->image_url, 'http') && ! str_starts_with($service->image_url, '/')) {
                Storage::disk('public')->delete($service->image_url);
            }

            $data['image_url'] = $request->file('service_image')->store('services', 'public');
        } elseif ($service?->image_url && ! str_starts_with($service->image_url, 'http') && ! str_starts_with($service->image_url, '/')) {
            if ($request->filled('image_url')) {
                Storage::disk('public')->delete($service->image_url);
            } else {
                $data['image_url'] = $service->image_url;
            }
        }

        unset($data['service_image']);

        return $data;
    }

    private function uniqueSlug(string $name, ?Service $service): string
    {
        $base = Str::slug($name) ?: 'service';
        $slug = $base;
        $suffix = 2;
        while (Service::where('slug', $slug)->when($service, fn ($q) => $q->whereKeyNot($service->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }
}

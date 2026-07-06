<?php

namespace App\Http\Controllers;

use App\Models\ContentBlock;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = $this->services();
        $projects = $this->projects();
        $testimonials = $this->testimonials();

        if (Schema::hasTable('content_blocks')) {
            $content = ContentBlock::where('page', 'home')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->keyBy('key')
                ->map(fn ($block) => $block->value);
        } else {
            $content = collect();
        }

        return view('home', compact('services', 'projects', 'testimonials', 'content'));
    }

    private function services(): Collection
    {
        if (! Schema::hasTable('services')) {
            return collect();
        }

        return Service::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();
    }

    private function projects(): Collection
    {
        if (! Schema::hasTable('projects')) {
            return collect();
        }

        return Project::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();
    }

    private function testimonials(): Collection
    {
        if (! Schema::hasTable('testimonials')) {
            return collect();
        }

        return Testimonial::query()
            ->orderBy('sort_order')
            ->take(6)
            ->get();
    }
}

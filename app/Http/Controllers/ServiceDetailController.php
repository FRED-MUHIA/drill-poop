<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class ServiceDetailController extends Controller
{
    public function show(Service $service): View
    {
        $projects = Project::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $services = Service::query()
            ->whereKeyNot($service->getKey())
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        return view('pages.service-detail', compact('service', 'projects', 'services'));
    }
}

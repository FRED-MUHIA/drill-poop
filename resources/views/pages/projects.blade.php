@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('projects_meta_title', 'Drillpop Projects | Starlink, TV Mounting, CCTV & Network Work'))
@section('meta_description', App\Models\ContentBlock::get('projects_meta_description', 'View Drillpop project examples across Starlink installation, TV mounting, network setup, CCTV, access control, and gate intercom systems.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('projects_hero_image', asset('images/projects/hero-starlink-coastal-installation.webp')))

@section('content')
<main class="page-shell">
    <section class="page-hero compact page-hero-tight projects-hero-tight" data-reveal>
        <div class="container page-hero-grid">
            <div class="page-hero-copy">
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('projects_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('projects_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('projects_hero_text') }}</p>
                <div class="page-hero-tags" aria-label="Project categories">
                    <span><i class="fa-solid fa-satellite-dish"></i> Starlink</span>
                    <span><i class="fa-solid fa-tv"></i> TV mounting</span>
                    <span><i class="fa-solid fa-network-wired"></i> Network setup</span>
                    <span><i class="fa-solid fa-shield-halved"></i> Access systems</span>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container project-grid">
            @forelse ($projects as $project)
                <article class="project-card">
                    <img src="{{ $project->image_src ?? App\Models\ContentBlock::imageUrl('projects_hero_image') }}" alt="{{ $project->title }}">
                    <div>
                        <span>{{ $project->location ?: App\Models\ContentBlock::get('projects_card_label', 'Installation Project') }}</span>
                        <h2>{{ $project->title }}</h2>
                        <p>{{ $project->summary }}</p>
                    </div>
                </article>
            @empty
                <p>{{ App\Models\ContentBlock::get('projects_empty_text', 'No projects available yet.') }}</p>
            @endforelse
        </div>
    </section>
</main>
@endsection

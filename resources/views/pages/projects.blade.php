@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('projects_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('projects_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('projects_hero_text') }}</p>
            </div>
            <img src="{{ App\Models\ContentBlock::imageUrl('projects_hero_image') }}" alt="Home improvement project tools">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container project-grid">
            @forelse ($projects as $project)
                <article class="project-card">
                    <img src="{{ $project->image_src ?? App\Models\ContentBlock::imageUrl('projects_hero_image') }}" alt="{{ $project->title }}">
                    <div>
                        <span>{{ App\Models\ContentBlock::get('projects_card_label', 'Drillpop Project') }}</span>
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

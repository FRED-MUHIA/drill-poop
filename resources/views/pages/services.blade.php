@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('services_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('services_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('services_hero_text') }}</p>
            </div>
            <img src="{{ App\Models\ContentBlock::imageUrl('services_hero_image') }}" alt="Painter working on a home wall">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container">
            <div class="page-card-grid services-page-grid">
                @forelse ($services as $service)
                    <article class="page-card service-page-card">
                        @if($service->icon)<i class="{{ $service->icon }}"></i>@endif
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->short_description }}</p>
                        <a href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('nav_booking') }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @empty
                    <p>{{ App\Models\ContentBlock::get('services_empty_text', 'No services available yet.') }}</p>
                @endforelse
            </div>
        </div>
    </section>
</main>
@endsection

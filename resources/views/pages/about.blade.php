@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('about_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('about_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('about_hero_text') }}</p>
                <a class="primary-btn" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('about_hero_btn') }} <i class="fa-regular fa-circle-right"></i></a>
            </div>
            <img src="{{ App\Models\ContentBlock::imageUrl('about_hero_image') }}" alt="Drillpop technician repairing a sink">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container split-feature">
            <div>
                <span class="section-kicker">{{ App\Models\ContentBlock::get('about_standard_kicker') }}</span>
                <h2>{{ App\Models\ContentBlock::get('about_standard_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('about_standard_text') }}</p>
            </div>
            <div class="page-card-grid">
                <article class="page-card"><i class="fa-solid fa-clipboard-check"></i><h3>{{ App\Models\ContentBlock::get('about_card_1_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_1_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-shield-heart"></i><h3>{{ App\Models\ContentBlock::get('about_card_2_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_2_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-phone-volume"></i><h3>{{ App\Models\ContentBlock::get('about_card_3_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_3_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-screwdriver-wrench"></i><h3>{{ App\Models\ContentBlock::get('about_card_4_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_4_text') }}</p></article>
            </div>
        </div>
    </section>
</main>
@endsection

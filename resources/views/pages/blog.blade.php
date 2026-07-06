@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('blog_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('blog_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('blog_hero_text') }}</p>
            </div>
            <img src="{{ App\Models\ContentBlock::get('blog_hero_image') }}" alt="Technician reviewing repair notes">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container blog-page-grid">
            @foreach ([
                ['image' => App\Models\ContentBlock::get('blog_article_1_image'), 'title' => App\Models\ContentBlock::get('blog_article_1_title'), 'text' => App\Models\ContentBlock::get('blog_article_1_text')],
                ['image' => App\Models\ContentBlock::get('blog_article_2_image'), 'title' => App\Models\ContentBlock::get('blog_article_2_title'), 'text' => App\Models\ContentBlock::get('blog_article_2_text')],
                ['image' => App\Models\ContentBlock::get('blog_article_3_image'), 'title' => App\Models\ContentBlock::get('blog_article_3_title'), 'text' => App\Models\ContentBlock::get('blog_article_3_text')],
            ] as $article)
                <article class="blog-card">
                    <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}">
                    <div>
                        <span>{{ App\Models\ContentBlock::get('blog_article_tag') }}</span>
                        <h2>{{ $article['title'] }}</h2>
                        <p>{{ $article['text'] }}</p>
                        <a href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('blog_article_link') }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection

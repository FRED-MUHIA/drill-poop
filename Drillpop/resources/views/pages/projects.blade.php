@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">Projects</span>
                <h1>Finished work with practical results.</h1>
                <p>Browse examples of the home repair, maintenance, and improvement jobs our team handles every week.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=760&q=85" alt="Home improvement project tools">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container project-grid">
            @foreach ([
                ['https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=760&q=85', 'Bathroom Pipe Repair', 'Resolved a hidden leak, replaced damaged fittings, and restored clean water flow.'],
                ['https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85', 'Interior Paint Refresh', 'Prepared walls, protected furniture, and delivered a bright finish in one visit.'],
                ['https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85', 'Maintenance Cleanup', 'Completed repairs, cleaning, and final walkthrough for a move-in ready home.'],
            ] as [$image, $title, $copy])
                <article class="project-card">
                    <img src="{{ $image }}" alt="{{ $title }}">
                    <div>
                        <span>Drillpop Project</span>
                        <h2>{{ $title }}</h2>
                        <p>{{ $copy }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection

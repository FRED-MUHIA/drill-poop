@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">Company News</span>
                <h1>Helpful repair notes from Drillpop.</h1>
                <p>Short guides for preventing common home issues and knowing when it is time to call a specialist.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1591955506264-3f5a6834570a?auto=format&fit=crop&w=760&q=85" alt="Technician reviewing repair notes">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container blog-page-grid">
            @foreach ([
                ['https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85', 'How we solve common household repair problems.', 'A look at how simple preparation helps technicians finish work faster and cleaner.'],
                ['https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85', 'When to call for plumbing maintenance.', 'The early signs that a leak, clog, or fixture issue needs professional attention.'],
                ['https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85', 'What to prepare before a handyman visit.', 'A quick checklist that helps homeowners get the most from a scheduled appointment.'],
            ] as [$image, $title, $copy])
                <article class="blog-card">
                    <img src="{{ $image }}" alt="{{ $title }}">
                    <div>
                        <span>Company Insights</span>
                        <h2>{{ $title }}</h2>
                        <p>{{ $copy }}</p>
                        <a href="{{ route('booking') }}">Ask Drillpop <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection

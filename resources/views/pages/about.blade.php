@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">About Drillpop</span>
                <h1>Reliable repair crews for busy homes.</h1>
                <p>We bring organized scheduling, careful workmanship, and practical repair advice to every visit.</p>
                <a class="primary-btn" href="{{ route('booking') }}">Book a Visit <i class="fa-regular fa-circle-right"></i></a>
            </div>
            <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85" alt="Drillpop technician repairing a sink">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container split-feature">
            <div>
                <span class="section-kicker">Our Standard</span>
                <h2>Clear quotes, tidy work, and repairs that hold up.</h2>
                <p>Drillpop handles plumbing, electrical, painting, door, window, cleaning, and maintenance tasks with trained specialists who respect your time and your space.</p>
            </div>
            <div class="page-card-grid">
                <article class="page-card"><i class="fa-solid fa-clipboard-check"></i><h3>Prepared Crews</h3><p>Every job starts with the right materials, notes, and schedule.</p></article>
                <article class="page-card"><i class="fa-solid fa-shield-heart"></i><h3>Home First</h3><p>We protect floors, clean work areas, and explain next steps clearly.</p></article>
                <article class="page-card"><i class="fa-solid fa-phone-volume"></i><h3>Fast Support</h3><p>Our office keeps appointments moving and follow-ups simple.</p></article>
                <article class="page-card"><i class="fa-solid fa-screwdriver-wrench"></i><h3>Broad Skillset</h3><p>One trusted team for the small repairs that keep homes working.</p></article>
            </div>
        </div>
    </section>
</main>
@endsection

@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">Our Services</span>
                <h1>One team for everyday repairs.</h1>
                <p>Choose the service you need and we will match the right Drillpop specialist to your home.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85" alt="Painter working on a home wall">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container">
            <div class="page-card-grid services-page-grid">
                @foreach ([
                    ['fa-solid fa-faucet-drip', 'Plumbing Service', 'Leaks, faucets, drains, fixture replacement, and water line checks.'],
                    ['fa-regular fa-lightbulb', 'Electrical Service', 'Switches, outlets, lighting, fixtures, and small electrical repairs.'],
                    ['fa-regular fa-building', 'Door & Windows', 'Alignment, hardware, sealing, weatherproofing, and glass support.'],
                    ['fa-solid fa-paint-roller', 'Home Painting', 'Touch-ups, room repainting, trim, wall prep, and finish repair.'],
                    ['fa-solid fa-spray-can-sparkles', 'Cleaning Service', 'Move-in, move-out, post-repair, and deep cleaning support.'],
                    ['fa-solid fa-house-chimney-crack', 'Remodeling Service', 'Small upgrades, repairs, replacement work, and room refreshes.'],
                    ['fa-regular fa-snowflake', 'Heating & Cooling', 'Thermostats, vents, filters, and minor comfort-system maintenance.'],
                    ['fa-solid fa-key', 'Locksmith Service', 'Locks, handles, keys, security hardware, and entry repair.'],
                ] as [$icon, $title, $copy])
                    <article class="page-card service-page-card">
                        <i class="{{ $icon }}"></i>
                        <h3>{{ $title }}</h3>
                        <p>{{ $copy }}</p>
                        <a href="{{ route('booking') }}">Book Service <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection

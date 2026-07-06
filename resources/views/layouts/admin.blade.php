<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Drillpop Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                @php($logo = App\Models\ContentBlock::get('logo_image'))
                @if($logo)
                    <img src="{{ App\Models\ContentBlock::imageUrl('logo_image') }}" alt="Drillpop" style="max-height:56px;width:auto;max-width:180px;border-radius:6px;display:block;margin:0 auto 8px">
                @else
                    <span style="align-self:center;margin-bottom:8px"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                @endif
                <small style="display:block;text-align:center;font-size:10px;letter-spacing:2px;color:#9edfd1">ADMIN CONSOLE</small>
            </a>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fa-solid fa-box-open"></i> Products</a>
                <a class="{{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}" href="{{ route('admin.invoices.index') }}"><i class="fa-solid fa-file-invoice-dollar"></i> Invoices</a>
                <a class="{{ request()->routeIs('admin.quotations.*') ? 'active' : '' }}" href="{{ route('admin.quotations.index') }}"><i class="fa-solid fa-file-invoice"></i> Quotations</a>
                <a class="{{ request()->routeIs('admin.receipts.*') ? 'active' : '' }}" href="{{ route('admin.receipts.index') }}"><i class="fa-solid fa-receipt"></i> Receipts</a>
                <a class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}"><i class="fa-solid fa-address-book"></i> Customers</a>
                <hr class="admin-nav-divider">
                <a class="{{ request()->routeIs('admin.content.*') ? 'active' : '' }}" href="{{ route('admin.content.index') }}"><i class="fa-solid fa-pencil"></i> Website Content</a>
                <a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><i class="fa-solid fa-wrench"></i> Services</a>
                <a class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}"><i class="fa-solid fa-hard-hat"></i> Projects</a>
                <a class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}"><i class="fa-solid fa-quote-right"></i> Testimonials</a>
            </nav>
            <div class="admin-sidebar-foot">
                <a href="{{ route('home') }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View website</a>
                <form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Sign out</button></form>
            </div>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <button class="admin-menu" id="adminMenu" type="button" aria-label="Toggle admin menu"><i class="fa-solid fa-bars"></i></button>
                <div><span>Drillpop Solutions</span><h1>@yield('page-title', 'Dashboard')</h1></div>
                <div class="admin-user"><span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div></div>
            </header>

            <main class="admin-main">
                @if (session('success'))<div class="admin-alert success"><i class="fa-solid fa-circle-check"></i>{{ session('success') }}</div>@endif
                @if ($errors->any())
                    <div class="admin-alert error"><i class="fa-solid fa-circle-exclamation"></i><div><strong>Please check the form.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        document.getElementById('adminMenu')?.addEventListener('click', () => document.body.classList.toggle('admin-nav-open'));
    </script>
    @stack('scripts')
</body>
</html>

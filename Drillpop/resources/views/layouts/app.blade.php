<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Drillpop Handyman'))</title>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-top">
            <div class="container header-top-inner">
                <a class="brand" href="{{ route('home') }}" aria-label="Drillpop home">
                    <span class="brand-worker">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </span>
                    <span>
                        <strong>DRILLPOP</strong>
                        <small>SOLUTIONS</small>
                    </span>
                </a>

                <div class="header-contact">
                    <span class="contact-item">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        <span><small>Email Us:</small> info@drillpop.com</span>
                    </span>
                    <span class="contact-divider"></span>
                    <span class="contact-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><small>Call Us Today:</small> 1-800-456-7890</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="nav-wrap">
            <div class="container nav-inner">
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <nav class="menu-links" id="menuLinks" aria-label="Main navigation">
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    <a class="{{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                    <a class="{{ request()->routeIs('shop', 'products.*') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                    <a class="{{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">Projects</a>
                    <a class="{{ request()->routeIs('booking') ? 'active' : '' }}" href="{{ route('booking') }}">Booking</a>
                    <a class="{{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a>
                    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a>
                </nav>

                <div class="nav-tools" aria-label="Quick tools">
                    <a href="{{ route('shop') }}" aria-label="Search products"><i class="fa-solid fa-magnifying-glass"></i></a>
                    <button class="cart-trigger" id="cartTrigger" type="button" aria-label="Open shopping cart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>

                <a class="appointment-link" href="{{ route('booking') }}">Book Appointment</a>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer" id="contact">
        <div class="footer-contact">
            <div class="container footer-contact-grid">
                <span><i class="fa-solid fa-location-dot"></i> 548 Talabari Town, Suite 2323<br>London, LA 252204</span>
                <span><i class="fa-regular fa-envelope"></i> Email Us:<br>info@drillpop.com</span>
                <span><i class="fa-solid fa-phone"></i> Call Us:<br>1-800-456-7890</span>
            </div>
        </div>

        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}" aria-label="Drillpop home">
                    <span class="brand-worker">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </span>
                    <span>
                        <strong>DRILLPOP</strong>
                        <small>SOLUTIONS</small>
                    </span>
                </a>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="Google"><i class="fa-brands fa-google-plus-g"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h3>Useful Links</h3>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('shop') }}">Shop Tools</a>
                <a href="{{ route('booking') }}">Schedule an Appointment</a>
                <a href="{{ route('projects') }}">Testimonials</a>
                <a href="{{ route('contact') }}">Contact Us</a>
            </div>

            <div class="footer-links">
                <h3>Services</h3>
                <a href="{{ route('services') }}">Home Maintenance</a>
                <a href="{{ route('services') }}">Electrical Service</a>
                <a href="{{ route('services') }}">Plumbing Service</a>
                <a href="{{ route('services') }}">Garden Service</a>
                <a href="{{ route('services') }}">Painting Service</a>
            </div>

            <div class="footer-mascot" aria-hidden="true">
                <span class="mascot-cape"></span>
                <span class="mascot-head"><i class="fa-solid fa-helmet-safety"></i></span>
                <span class="mascot-body">H</span>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; {{ now()->year }} Drillpop. All rights reserved.</p>
                <span>Privacy Policy | Terms and Conditions</span>
            </div>
        </div>
    </footer>

    <div class="cart-backdrop" id="cartBackdrop" hidden></div>
    <aside class="cart-drawer" id="cartDrawer" aria-labelledby="cartTitle" aria-hidden="true">
        <div class="cart-drawer-head">
            <div>
                <span>Your order</span>
                <h2 id="cartTitle">Shopping cart</h2>
            </div>
            <button id="cartClose" type="button" aria-label="Close shopping cart"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-drawer-foot" id="cartFooter" hidden>
            <div class="cart-subtotal"><span>Subtotal</span><strong id="cartSubtotal">$0.00</strong></div>
            <p>Taxes and delivery are confirmed with your order.</p>
            <a class="cart-checkout" href="mailto:orders@drillpop.com?subject=Drillpop%20product%20order">Request order</a>
        </div>
    </aside>

    <div class="shop-toast" id="shopToast" role="status" aria-live="polite"></div>

    @vite('resources/js/app.js')
</body>
</html>

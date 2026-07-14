<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Drillpop Handyman'))</title>
    @php($favicon = App\Models\ContentBlock::get('favicon_image'))
    <link rel="icon" href="{{ $favicon ? App\Models\ContentBlock::imageUrl('favicon_image') : asset('favicon.ico') }}">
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
                <a class="brand" href="{{ route('home') }}" aria-label="{{ App\Models\ContentBlock::get('brand_name', 'Drillpop') }} home">
                    @php($logo = App\Models\ContentBlock::get('logo_image'))
                    @if($logo)
                        <img src="{{ App\Models\ContentBlock::imageUrl('logo_image') }}" alt="{{ App\Models\ContentBlock::get('brand_name') }}" style="height:48px;width:auto">
                    @else
                        <span class="brand-worker">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </span>
                        <span>
                            <strong>{{ App\Models\ContentBlock::get('brand_name') }}</strong>
                            <small>{{ App\Models\ContentBlock::get('brand_subtitle') }}</small>
                        </span>
                    @endif
                </a>

                <div class="header-contact">
                    <span class="contact-item">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        <span><small>{{ App\Models\ContentBlock::get('header_email_label') }}:</small> {{ App\Models\ContentBlock::get('site_email') }}</span>
                    </span>
                    <span class="contact-divider"></span>
                    <span class="contact-item">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><small>{{ App\Models\ContentBlock::get('header_phone_label') }}:</small> {{ App\Models\ContentBlock::get('site_phone') }}</span>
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
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ App\Models\ContentBlock::get('nav_home') }}</a>
                    <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ App\Models\ContentBlock::get('nav_about') }}</a>
                    <a class="{{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">{{ App\Models\ContentBlock::get('nav_services') }}</a>
                    <a class="{{ request()->routeIs('shop', 'products.*') ? 'active' : '' }}" href="{{ route('shop') }}">{{ App\Models\ContentBlock::get('nav_shop') }}</a>
                    <a class="{{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">{{ App\Models\ContentBlock::get('nav_projects') }}</a>
                    <a class="{{ request()->routeIs('booking') ? 'active' : '' }}" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('nav_booking') }}</a>
                    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ App\Models\ContentBlock::get('nav_contact') }}</a>
                </nav>

                <div class="nav-tools" aria-label="Quick tools">
                    <a href="{{ route('shop') }}" aria-label="{{ App\Models\ContentBlock::get('shop_search_placeholder', 'Search products') }}"><i class="fa-solid fa-magnifying-glass"></i></a>
                    <button class="cart-trigger" id="cartTrigger" type="button" aria-label="{{ App\Models\ContentBlock::get('header_cart_title', 'Shopping cart') }}">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>

                <a class="appointment-link" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('header_book_btn') }}</a>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer" id="contact">
        <div class="footer-contact">
            <div class="container footer-contact-grid">
                <span><i class="fa-solid fa-location-dot"></i> {{ App\Models\ContentBlock::get('site_address') }}</span>
                <span><i class="fa-regular fa-envelope"></i> {{ App\Models\ContentBlock::get('header_email_label') }}:<br>{{ App\Models\ContentBlock::get('site_email') }}</span>
                <span><i class="fa-solid fa-phone"></i> {{ App\Models\ContentBlock::get('header_phone_label') }}:<br>{{ App\Models\ContentBlock::get('site_phone') }}</span>
            </div>
        </div>

        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}" aria-label="{{ App\Models\ContentBlock::get('brand_name', 'Drillpop') }} home">
                    @php($logo = App\Models\ContentBlock::get('logo_image'))
                    @if($logo)
                        <img src="{{ App\Models\ContentBlock::imageUrl('logo_image') }}" alt="{{ App\Models\ContentBlock::get('brand_name') }}" style="height:48px;width:auto">
                    @else
                        <span class="brand-worker">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </span>
                        <span>
                            <strong>{{ App\Models\ContentBlock::get('brand_name') }}</strong>
                            <small>{{ App\Models\ContentBlock::get('brand_subtitle') }}</small>
                        </span>
                    @endif
                </a>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="Google"><i class="fa-brands fa-google-plus-g"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h3>{{ App\Models\ContentBlock::get('footer_useful_links_title') }}</h3>
                <a href="{{ route('home') }}">{{ App\Models\ContentBlock::get('footer_link_home') }}</a>
                <a href="{{ route('about') }}">{{ App\Models\ContentBlock::get('footer_link_about') }}</a>
                <a href="{{ route('shop') }}">{{ App\Models\ContentBlock::get('footer_link_shop') }}</a>
                <a href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('footer_link_booking') }}</a>
                <a href="{{ route('projects') }}">{{ App\Models\ContentBlock::get('footer_link_projects') }}</a>
                <a href="{{ route('contact') }}">{{ App\Models\ContentBlock::get('footer_link_contact') }}</a>
            </div>

            <div class="footer-links">
                <h3>{{ App\Models\ContentBlock::get('footer_services_title') }}</h3>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_1') }}</a>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_2') }}</a>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_3') }}</a>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_4') }}</a>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_5') }}</a>
            </div>

            <div class="footer-mascot" aria-hidden="true">
                <span class="mascot-cape"></span>
                <span class="mascot-head"><i class="fa-solid fa-helmet-safety"></i></span>
                <span class="mascot-body">H</span>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>{!! App\Models\ContentBlock::get('footer_copyright') !!}</p>
                <span>{{ App\Models\ContentBlock::get('footer_privacy') }}</span>
            </div>
        </div>
    </footer>

    <div class="cart-backdrop" id="cartBackdrop" hidden></div>
    <aside class="cart-drawer" id="cartDrawer" aria-labelledby="cartTitle" aria-hidden="true"
        data-empty-title="{{ App\Models\ContentBlock::get('header_cart_empty', 'Your cart is ready') }}"
        data-empty-text="{{ App\Models\ContentBlock::get('header_cart_empty_sub', 'Add a few dependable tools and they will show up here.') }}"
        data-checkout-email="{{ App\Models\ContentBlock::get('site_email', 'orders@drillpop.com') }}"
        data-checkout-subject="{{ App\Models\ContentBlock::get('header_cart_subject', 'Drillpop product order') }}"
        data-checkout-intro="{{ App\Models\ContentBlock::get('header_cart_email_intro', 'Hello Drillpop, I would like to order:') }}"
        data-checkout-total-label="{{ App\Models\ContentBlock::get('header_cart_email_total', 'Estimated subtotal:') }}"
        data-added-suffix="{{ App\Models\ContentBlock::get('header_cart_added_suffix', 'added to your cart') }}">
        <div class="cart-drawer-head">
            <div>
                <span>{{ App\Models\ContentBlock::get('header_cart_label') }}</span>
                <h2 id="cartTitle">{{ App\Models\ContentBlock::get('header_cart_title') }}</h2>
            </div>
            <button id="cartClose" type="button" aria-label="{{ App\Models\ContentBlock::get('header_cart_title', 'Shopping cart') }}"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-drawer-foot" id="cartFooter" hidden>
            <div class="cart-subtotal"><span>{{ App\Models\ContentBlock::get('header_cart_subtotal', 'Subtotal') }}</span><strong id="cartSubtotal">KSH 0.00</strong></div>
            <p>{{ App\Models\ContentBlock::get('header_cart_taxes', 'Taxes and delivery are confirmed with your order.') }}</p>
            <a class="cart-checkout" href="mailto:{{ App\Models\ContentBlock::get('site_email', 'orders@drillpop.com') }}?subject={{ rawurlencode(App\Models\ContentBlock::get('header_cart_subject', 'Drillpop product order')) }}">{{ App\Models\ContentBlock::get('header_cart_checkout', 'Request order') }}</a>
        </div>
    </aside>

    <div class="shop-toast" id="shopToast" role="status" aria-live="polite"></div>

    @vite('resources/js/app.js')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (() => {
            try {
                const storedTheme = localStorage.getItem('drillpop-theme');
                document.documentElement.dataset.theme = storedTheme || 'light';
            } catch {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    @php
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', config('app.name', 'Drillpop Solutions'))), ENT_QUOTES, 'UTF-8');
        $seoDescription = html_entity_decode(trim($__env->yieldContent('meta_description', 'Drillpop Solutions provides biometric access control, CCTV, intercom, TV mounting, internet extension, Starlink, and network booster installation services.')), ENT_QUOTES, 'UTF-8');
        $seoImage = trim($__env->yieldContent('meta_image', App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/projects/hero-starlink-coastal-installation.webp'))));
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:site_name" content="{{ App\Models\ContentBlock::get('site_name', 'Drillpop') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    @php($favicon = App\Models\ContentBlock::get('favicon_image'))
    <link rel="icon" href="{{ $favicon ? App\Models\ContentBlock::imageUrl('favicon_image') : asset('favicon.ico') }}">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @yield('head')
    @yield('structured_data')
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="header-top">
            <div class="container header-top-inner">
                <a class="brand header-brand" href="{{ route('home') }}" aria-label="{{ App\Models\ContentBlock::get('brand_name', 'Drillpop') }} home">
                    @php($logo = App\Models\ContentBlock::get('logo_image'))
                    @if($logo)
                        <img src="{{ App\Models\ContentBlock::imageUrl('logo_image') }}" alt="{{ App\Models\ContentBlock::get('brand_name') }}">
                    @else
                        <span class="brand-worker brand-monogram">dp</span>
                        <span>
                            <strong>{{ App\Models\ContentBlock::get('brand_name') }}</strong>
                            <small>{{ App\Models\ContentBlock::get('brand_subtitle') }}</small>
                        </span>
                    @endif
                </a>
                <div class="header-contact">
                    <a class="contact-item" href="mailto:{{ App\Models\ContentBlock::get('site_email') }}">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        <span><small>{{ App\Models\ContentBlock::get('header_email_label') }}:</small>{{ App\Models\ContentBlock::get('site_email') }}</span>
                    </a>
                    <span class="contact-divider"></span>
                    <a class="contact-item" href="tel:{{ preg_replace('/[^0-9+]/', '', App\Models\ContentBlock::get('site_phone')) }}">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><small>{{ App\Models\ContentBlock::get('header_phone_label') }}:</small>{{ App\Models\ContentBlock::get('site_phone') }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="nav-wrap">
            <div class="container nav-inner">
                <nav class="menu-links" id="menuLinks" aria-label="Main navigation" aria-hidden="false">
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ App\Models\ContentBlock::get('nav_home') }}</a>
                    <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ App\Models\ContentBlock::get('nav_about') }}</a>
                    <a class="{{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">{{ App\Models\ContentBlock::get('nav_services') }}</a>
                    <a class="{{ request()->routeIs('shop', 'products.*') ? 'active' : '' }}" href="{{ route('shop') }}">{{ App\Models\ContentBlock::get('nav_shop') }}</a>
                    <a class="{{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">{{ App\Models\ContentBlock::get('nav_projects') }}</a>
                    <a class="{{ request()->routeIs('booking') ? 'active' : '' }}" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('nav_booking') }}</a>
                    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ App\Models\ContentBlock::get('nav_contact') }}</a>
                </nav>

                <div class="nav-tools" aria-label="Quick tools">
                    <a class="icon-link" href="{{ route('shop') }}" aria-label="{{ App\Models\ContentBlock::get('shop_search_placeholder', 'Search products') }}"><i class="fa-solid fa-magnifying-glass"></i></a>
                    <button class="cart-trigger" id="cartTrigger" type="button" aria-label="{{ App\Models\ContentBlock::get('header_cart_title', 'Shopping cart') }}">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch to dark mode" aria-pressed="false">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                </div>

                <a class="appointment-link" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('header_book_btn') }}</a>
                <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open menu" aria-controls="menuLinks" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer" id="contact">
        <div class="footer-contact">
            <div class="container footer-contact-grid">
                <span class="footer-contact-item"><i class="fa-solid fa-location-dot"></i><span>{{ App\Models\ContentBlock::get('site_address') }}</span></span>
                <a class="footer-contact-item" href="mailto:{{ App\Models\ContentBlock::get('site_email') }}"><i class="fa-regular fa-envelope"></i><span><small>{{ App\Models\ContentBlock::get('header_email_label') }}:</small>{{ App\Models\ContentBlock::get('site_email') }}</span></a>
                <a class="footer-contact-item" href="tel:{{ preg_replace('/[^0-9+]/', '', App\Models\ContentBlock::get('site_phone')) }}"><i class="fa-solid fa-phone"></i><span><small>{{ App\Models\ContentBlock::get('header_phone_label') }}:</small>{{ App\Models\ContentBlock::get('site_phone') }}</span></a>
            </div>
        </div>

        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}" aria-label="{{ App\Models\ContentBlock::get('brand_name', 'Drillpop') }} home">
                    @php($logo = App\Models\ContentBlock::get('logo_image'))
                    @if($logo)
                        <img src="{{ App\Models\ContentBlock::imageUrl('logo_image') }}" alt="{{ App\Models\ContentBlock::get('brand_name') }}">
                    @else
                        <span class="brand-worker brand-monogram">dp</span>
                        <span>
                            <strong>{{ App\Models\ContentBlock::get('brand_name') }}</strong>
                            <small>{{ App\Models\ContentBlock::get('brand_subtitle') }}</small>
                        </span>
                    @endif
                </a>
                <p>{{ App\Models\ContentBlock::get('about_standard_text', 'Biometric access control, CCTV, gate intercom, TV mounting, internet extension, Starlink, and network booster installation support for homes and businesses.') }}</p>
                <div class="footer-social">
                    <a href="{{ App\Models\ContentBlock::get('social_whatsapp_url', '#') }}" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i><span>WhatsApp</span></a>
                    <a href="{{ App\Models\ContentBlock::get('social_facebook_url', '#') }}" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                    <a href="{{ App\Models\ContentBlock::get('social_instagram_url', '#') }}" aria-label="Instagram"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
                    <a href="{{ App\Models\ContentBlock::get('social_x_url', '#') }}" aria-label="X"><i class="fa-brands fa-x-twitter"></i><span>X</span></a>
                    <a href="{{ App\Models\ContentBlock::get('social_linkedin_url', '#') }}" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i><span>LinkedIn</span></a>
                    <a href="{{ App\Models\ContentBlock::get('social_telegram_url', '#') }}" aria-label="Telegram"><i class="fa-brands fa-telegram"></i><span>Telegram</span></a>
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
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_6', 'Starlink Installation') }}</a>
                <a href="{{ route('services') }}">{{ App\Models\ContentBlock::get('footer_service_7', 'Network Boosters Installation') }}</a>
            </div>

            <div class="footer-links footer-contact-col">
                <h3>Contact</h3>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', App\Models\ContentBlock::get('site_phone')) }}">{{ App\Models\ContentBlock::get('site_phone') }}</a>
                <a href="mailto:{{ App\Models\ContentBlock::get('site_email') }}">{{ App\Models\ContentBlock::get('site_email') }}</a>
                <span>{{ App\Models\ContentBlock::get('site_address') }}</span>
                <span>{{ App\Models\ContentBlock::get('site_service_area') }}</span>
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

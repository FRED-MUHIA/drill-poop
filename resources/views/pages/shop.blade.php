@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('shop_meta_title', 'Shop Installation Equipment | Drillpop Solutions'))
@section('meta_description', App\Models\ContentBlock::get('shop_meta_description', 'Shop selected installation essentials for security, connectivity, Starlink, CCTV, access control, intercoms, TV mounting, internet extension, and network booster work.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('shop_slide_1_image', asset('images/projects/hero-starlink-coastal-installation.webp')))

@section('content')
<main class="page-shell shop-page">
    <section class="shop-hero" data-reveal>
        <div class="container shop-hero-grid">
            <div class="shop-hero-copy">
                <span class="shop-eyebrow">{{ App\Models\ContentBlock::get('shop_eyebrow') }}</span>
                <h1>{{ App\Models\ContentBlock::get('shop_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('shop_text') }}</p>
                <a class="shop-hero-action" href="#catalog">{{ App\Models\ContentBlock::get('shop_hero_action', 'Shop the collection') }} <i class="fa-solid fa-arrow-down"></i></a>
                <div class="shop-perks" aria-label="Shopping benefits">
                    <span><i class="fa-solid fa-truck-fast"></i> {{ App\Models\ContentBlock::get('shop_perk_1') }}</span>
                    <span><i class="fa-solid fa-rotate-left"></i> {{ App\Models\ContentBlock::get('shop_perk_2') }}</span>
                    <span><i class="fa-solid fa-shield-halved"></i> {{ App\Models\ContentBlock::get('shop_perk_3') }}</span>
                </div>
            </div>
            @php
                $shopSlides = [
                    ['image' => App\Models\ContentBlock::imageUrl('shop_slide_1_image', asset('images/projects/rooftop-starlink-installation.webp')), 'alt' => App\Models\ContentBlock::get('shop_slide_1_alt', 'Installation equipment for connectivity work'), 'price' => App\Models\ContentBlock::get('shop_slide_1_price', 'KSH 89')],
                    ['image' => App\Models\ContentBlock::imageUrl('shop_slide_2_image', asset('images/projects/network-power-equipment-setup.webp')), 'alt' => App\Models\ContentBlock::get('shop_slide_2_alt', 'Mounting equipment for installation work'), 'price' => App\Models\ContentBlock::get('shop_slide_2_price', 'KSH 129')],
                    ['image' => App\Models\ContentBlock::imageUrl('shop_slide_3_image', asset('images/projects/coastal-starlink-installation.webp')), 'alt' => App\Models\ContentBlock::get('shop_slide_3_alt', 'Security and network installation equipment'), 'price' => App\Models\ContentBlock::get('shop_slide_3_price', 'KSH 54')],
                ];
            @endphp
            <div class="shop-hero-visual image-slider shop-image-slider" data-image-slider data-interval="4000" aria-label="Featured shop products">
                <div class="shop-hero-orbit"></div>
                <div class="slider-track">
                    @foreach ($shopSlides as $index => $slide)
                        <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" class="image-slide {{ $index === 0 ? 'active' : '' }}" data-slide data-slide-price="{{ $slide['price'] }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                    @endforeach
                </div>
                <div class="slider-dots" aria-label="Choose a featured product">
                    @foreach ($shopSlides as $index => $slide)
                        <button type="button" class="{{ $index === 0 ? 'active' : '' }}" data-slider-dot aria-label="Show product {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                    @endforeach
                </div>
                <div class="hero-price-tag"><small>{{ App\Models\ContentBlock::get('shop_featured_from', 'Featured from') }}</small><strong data-slider-price>{{ App\Models\ContentBlock::get('shop_slide_1_price', 'KSH 89') }}</strong></div>
            </div>
        </div>
    </section>

    <section class="shop-catalog" id="catalog">
        <div class="container">
            <div class="catalog-heading" data-reveal>
                <div>
                    <span class="shop-eyebrow dark">{{ App\Models\ContentBlock::get('shop_catalog_title') }}</span>
                    <h2>{{ App\Models\ContentBlock::get('shop_catalog_subtitle', 'Shop our essentials') }}</h2>
                </div>
                <p>{{ App\Models\ContentBlock::get('shop_text') }}</p>
                <button class="page-cart-trigger" id="cartTrigger" type="button" aria-label="{{ App\Models\ContentBlock::get('header_cart_title', 'Shopping cart') }}">
                    <i class="fa-solid fa-bag-shopping"></i> Cart <span class="cart-count" id="cartCount">0</span>
                </button>
            </div>

            <form class="shop-toolbar" method="GET" action="{{ route('shop') }}" data-reveal>
                <div class="category-tabs" aria-label="Product categories">
                    <a class="{{ $activeCategory === '' ? 'active' : '' }}" href="{{ route('shop', array_filter(['q' => $search])) }}">{{ App\Models\ContentBlock::get('shop_all_tools', 'All equipment') }}</a>
                    @foreach ($categories as $slug => $category)
                        <a class="{{ $activeCategory === $slug ? 'active' : '' }}" href="{{ route('shop', array_filter(['category' => $slug, 'q' => $search])) }}">{{ $category }}</a>
                    @endforeach
                </div>
                <label class="product-search">
                    <span class="sr-only">{{ App\Models\ContentBlock::get('shop_search_placeholder', 'Search products') }}</span>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="q" value="{{ $search }}" placeholder="{{ App\Models\ContentBlock::get('shop_search_placeholder', 'Search products') }}">
                    @if ($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                </label>
            </form>

            @if ($products->isEmpty())
                <div class="shop-empty" data-reveal>
                    <i class="fa-solid fa-toolbox"></i>
                    <h2>{{ App\Models\ContentBlock::get('shop_empty_title', 'No equipment found') }}</h2>
                    <p>{{ App\Models\ContentBlock::get('shop_empty_text', 'Try a different search or browse the complete collection.') }}</p>
                    <a href="{{ route('shop') }}">{{ App\Models\ContentBlock::get('shop_empty_button', 'View all products') }}</a>
                </div>
            @else
                <div class="product-grid" data-reveal>
                    @foreach ($products as $product)
                        @php($cartProduct = ['slug' => $product['slug'], 'name' => $product['name'], 'price' => $product['price'], 'image' => $product['image']])
                        <article class="product-card">
                            <a class="product-image" href="{{ route('products.show', $product['slug']) }}">
                                @if ($product['badge'])
                                    <span class="product-badge">{{ $product['badge'] }}</span>
                                @endif
                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                                <span class="product-view">{{ App\Models\ContentBlock::get('shop_product_view', 'View product') }} <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                            <div class="product-card-body">
                                <span class="product-category">{{ $product['category'] }}</span>
                                <h3><a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a></h3>
                                <div class="product-rating" aria-label="Rated {{ $product['rating'] }} out of 5">
                                    <span>★★★★★</span> {{ $product['rating'] }} <small>({{ $product['reviews'] }})</small>
                                </div>
                                <div class="product-card-foot">
                                    <p class="product-price">
KSH {{ number_format($product['price'], 2) }}
                                                        @if ($product['old_price'])<del>KSH {{ number_format($product['old_price'], 2) }}</del>@endif
                                    </p>
                                    <button class="add-to-cart" type="button" aria-label="Add {{ $product['name'] }} to cart"
                                        data-product="{{ json_encode($cartProduct) }}">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="shop-support" data-reveal>
        <div class="container shop-support-inner">
            <div>
                <span class="shop-eyebrow">{{ App\Models\ContentBlock::get('shop_support_title') }}</span>
                <h2>{{ App\Models\ContentBlock::get('shop_support_text') }}</h2>
                <p>{{ App\Models\ContentBlock::get('shop_text') }}</p>
            </div>
            <a href="{{ route('contact') }}">{{ App\Models\ContentBlock::get('shop_support_button', 'Talk to an expert') }} <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>
</main>
@endsection

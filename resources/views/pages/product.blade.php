@extends('layouts.app')

@section('title', $product['name'].' | '.App\Models\ContentBlock::get('site_name', 'Drillpop').' '.App\Models\ContentBlock::get('nav_shop', 'Shop'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product['description'] ?? $product['name']), 155))
@section('meta_image', $product['image'])

@section('content')
@php($cartProduct = ['slug' => $product['slug'], 'name' => $product['name'], 'price' => $product['price'], 'image' => $product['image']])
<main class="page-shell product-detail-page">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <a href="{{ route('home') }}">{{ App\Models\ContentBlock::get('nav_home', 'Home') }}</a><i class="fa-solid fa-chevron-right"></i>
            <a href="{{ route('shop') }}">{{ App\Models\ContentBlock::get('nav_shop', 'Shop') }}</a><i class="fa-solid fa-chevron-right"></i>
            <span>{{ $product['name'] }}</span>
        </div>
    </nav>

    <section class="product-detail-section" data-reveal>
        <div class="container product-detail-grid">
            <div class="product-gallery">
                @if ($product['badge'])<span class="product-badge">{{ $product['badge'] }}</span>@endif
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
            </div>
            <div class="product-info">
                <span class="product-category">{{ $product['category'] }}</span>
                <h1>{{ $product['name'] }}</h1>
                <div class="product-rating detail-rating" aria-label="Rated {{ $product['rating'] }} out of 5">
                    <span>★★★★★</span> <strong>{{ $product['rating'] }}</strong> <small>{{ $product['reviews'] }} {{ App\Models\ContentBlock::get('product_reviews_label', 'verified reviews') }}</small>
                </div>
                <p class="detail-price">KSH {{ number_format($product['price'], 2) }} @if ($product['old_price'])<del>KSH {{ number_format($product['old_price'], 2) }}</del>@endif</p>
                <p class="product-description">{{ $product['description'] }}</p>

                <ul class="product-features">
                    @foreach ($product['features'] as $feature)
                        <li><i class="fa-solid fa-check"></i>{{ $feature }}</li>
                    @endforeach
                </ul>

                <div class="product-purchase">
                    <label class="quantity-control">
                        <span>{{ App\Models\ContentBlock::get('product_quantity_label', 'Quantity') }}</span>
                        <select id="productQuantity">
                            @for ($quantity = 1; $quantity <= min(8, $product['stock']); $quantity++)
                                <option value="{{ $quantity }}">{{ $quantity }}</option>
                            @endfor
                        </select>
                    </label>
                    <button class="detail-add-to-cart add-to-cart" type="button"
                        data-quantity-source="productQuantity"
                        data-product="{{ json_encode($cartProduct) }}">
                        <i class="fa-solid fa-bag-shopping"></i> {{ App\Models\ContentBlock::get('product_add_to_cart', 'Add to cart') }}
                    </button>
                    <button class="page-cart-trigger" id="cartTrigger" type="button" aria-label="{{ App\Models\ContentBlock::get('header_cart_title', 'Shopping cart') }}">
                        <i class="fa-solid fa-bag-shopping"></i> Cart <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>
                <p class="stock-note"><i class="fa-solid fa-circle-check"></i> {{ App\Models\ContentBlock::get('product_stock_prefix', 'In stock') }} — {{ $product['stock'] }} {{ App\Models\ContentBlock::get('product_stock_suffix', 'ready to dispatch') }}</p>

                <div class="detail-assurances">
                    <span><i class="fa-solid fa-truck-fast"></i><strong>{{ App\Models\ContentBlock::get('shop_perk_1') }}</strong><small>{{ App\Models\ContentBlock::get('product_assurance_delivery', 'Tracked to your door') }}</small></span>
                    <span><i class="fa-solid fa-rotate-left"></i><strong>{{ App\Models\ContentBlock::get('product_assurance_returns_title', 'Easy returns') }}</strong><small>{{ App\Models\ContentBlock::get('product_assurance_returns_text', '30-day return window') }}</small></span>
                    <span><i class="fa-solid fa-shield-halved"></i><strong>{{ App\Models\ContentBlock::get('shop_perk_3') }}</strong><small>{{ App\Models\ContentBlock::get('product_assurance_guarantee', 'Drillpop guarantee') }}</small></span>
                </div>
            </div>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="related-products" data-reveal>
            <div class="container">
                <div class="catalog-heading">
                    <div><span class="shop-eyebrow dark">{{ App\Models\ContentBlock::get('product_related_kicker', 'More to explore') }}</span><h2>{{ App\Models\ContentBlock::get('product_related_title', 'Related products') }}</h2></div>
                    <a href="{{ route('shop', ['category' => $product['category_slug']]) }}">{{ App\Models\ContentBlock::get('product_related_button', 'View category') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="product-grid compact-grid">
                    @foreach ($relatedProducts as $related)
                        @php($relatedCartProduct = ['slug' => $related['slug'], 'name' => $related['name'], 'price' => $related['price'], 'image' => $related['image']])
                        <article class="product-card">
                            <a class="product-image" href="{{ route('products.show', $related['slug']) }}">
                                <img src="{{ $related['image'] }}" alt="{{ $related['name'] }}" loading="lazy">
                            </a>
                            <div class="product-card-body">
                                <span class="product-category">{{ $related['category'] }}</span>
                                <h3><a href="{{ route('products.show', $related['slug']) }}">{{ $related['name'] }}</a></h3>
                                <div class="product-card-foot">
                                    <p class="product-price">KSH {{ number_format($related['price'], 2) }}</p>
                                    <button class="add-to-cart" type="button" aria-label="Add {{ $related['name'] }} to cart"
                                        data-product="{{ json_encode($relatedCartProduct) }}"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>
@endsection

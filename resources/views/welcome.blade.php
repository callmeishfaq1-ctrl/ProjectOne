@extends('layouts.app')

@section('content')

<!-- MAIN SLIDER SECTION -->
<section class="slider-area">
    <div class="bz-single-slider mt-0">
        <div class="container-fluid p-0">
            <div class="main-slider-wrapper">
                <div class="main-slider-container">
                    <!-- STATIC SLIDER IMAGES -->
                    <div class="main-slide">
                        <div class="slide-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-1.png') }}" alt="Slider 1" class="slider-image">
                            </a>
                            <div class="slide-content">
                                <h2 class="slide-title">New Collection</h2>
                                <p class="slide-price">Discover our latest arrivals</p>
                                <a href="{{ route('shop') }}" class="btn-shop-now">Shop Now →</a>
                            </div>
                        </div>
                    </div>

                    <div class="main-slide">
                        <div class="slide-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-2.png') }}" alt="Slider 2" class="slider-image">
                            </a>
                            <div class="slide-content">
                                <h2 class="slide-title">Special Offers</h2>
                                <p class="slide-price">Up to 50% off</p>
                                <a href="{{ route('shop') }}" class="btn-shop-now">Shop Now →</a>
                            </div>
                        </div>
                    </div>

                    <div class="main-slide">
                        <div class="slide-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-bg.png') }}" alt="Slider 3" class="slider-image">
                            </a>
                            <div class="slide-content">
                                <h2 class="slide-title">Trending Now</h2>
                                <p class="slide-price">Best selling products</p>
                                <a href="{{ route('shop') }}" class="btn-shop-now">Shop Now →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORY SECTION -->
<section class="category-area pt-80 pb-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="section-title text-center mb-50">
                    <h2 style="font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">SHOP BY CATEGORY</h2>
                    <img src="{{ asset('assets/img/icon/title-icon.png') }}" alt="">
                </div>
            </div>
        </div>

        <div class="category-grid">
            <div class="category-card">
                <a href="{{ route('category.gardening') }}" class="d-block">
                    <div class="category-img">
                        <img src="{{ asset('assets/img/trending/1.jpg') }}" alt="Gardening">
                        <div class="category-overlay">
                            <h5 class="category-title">GARDENING</h5>
                            <span class="shop-now">Shop Now →</span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="category-card">
                <a href="{{ route('category.household') }}" class="d-block">
                    <div class="category-img">
                        <img src="{{ asset('assets/img/trending/2.jpg') }}" alt="Household">
                        <div class="category-overlay">
                            <h5 class="category-title">HOUSEHOLD</h5>
                            <span class="shop-now">Shop Now →</span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="category-card">
                <a href="{{ route('category.kids') }}" class="d-block">
                    <div class="category-img">
                        <img src="{{ asset('assets/img/trending/3.jpg') }}" alt="Kids">
                        <div class="category-overlay">
                            <h5 class="category-title">KIDS</h5>
                            <span class="shop-now">Shop Now →</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- TRENDING PRODUCTS SLIDER -->
<section class="season-area pt-50 pb-100 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="section-title text-center mb-50">
                    <h3 style="font-weight: bold; color: #333;">TRENDING PRODUCTS</h3>
                    <p class="text-muted">Discover our most popular items</p>
                </div>
            </div>
        </div>

        <div class="trending-slider-wrapper">
            <div class="trending-slider-container" id="trendingSlider">
                @php
                    $trendingCount = $trendingProducts->count();
                @endphp

                @forelse($trendingProducts as $product)
                    @php
                        $firstImage = $product->images()->first();
                        $imageUrl = $firstImage ? $firstImage->image_url : asset('assets/img/placeholder-product.jpg');
                    @endphp
                    <div class="trending-slide">
                        <div class="product-card" onclick="window.location.href='{{ route('product.details', $product->id) }}'">
                            <div class="product-img">
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
                                @if($product->has_discount && $product->discount_percentage > 0)
                                    <span class="sale-badge">-{{ $product->discount_percentage }}%</span>
                                @endif
                                @if($product->is_trending)
                                    <span class="trend-badge">🔥 Trending</span>
                                @endif
                            </div>
                            <div class="product-info">
                                <h5 class="product-name">{{ $product->name }}</h5>
                                <div class="product-price">
                                    @if($product->has_discount && $product->discount_percentage > 0)
                                        <span class="current-price">£{{ number_format($product->price, 2) }}</span>
                                        <span class="old-price">£{{ number_format($product->compare_price, 2) }}</span>
                                    @else
                                        <span class="current-price">£{{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                <button class="view-details-btn" onclick="event.stopPropagation(); window.location.href='{{ route('product.details', $product->id) }}'">
                                    View Details →
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="trending-slide" style="width: 100%;">
                        <div class="product-card" style="padding: 60px 20px; text-align: center;">
                            <h4 style="color: #666;">No Trending Products</h4>
                            <p style="color: #999;">Check back later for trending items</p>
                            <a href="{{ route('shop') }}" class="btn" style="background: #daa520; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 10px;">Shop Now</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

@stop

@push('styles')
<style>
    /* ========== MAIN SLIDER ========== */
    .main-slider-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
    }
    
    .main-slider-container {
        display: flex;
        width: 300%;
        animation: slideAnimation 12s infinite;
        will-change: transform;
    }
    
    @keyframes slideAnimation {
        0% { transform: translateX(0%); }
        30% { transform: translateX(0%); }
        33% { transform: translateX(-33.33%); }
        63% { transform: translateX(-33.33%); }
        66% { transform: translateX(-66.66%); }
        96% { transform: translateX(-66.66%); }
        100% { transform: translateX(0%); }
    }
    
    .main-slide {
        min-width: 33.33%;
        position: relative;
        flex-shrink: 0;
    }
    
    .slider-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        display: block;
    }
    
    .slide-content {
        position: absolute;
        bottom: 50px;
        left: 50px;
        z-index: 10;
        background: rgba(0, 0, 0, 0.6);
        padding: 25px 35px;
        border-radius: 10px;
        max-width: 450px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.15);
    }
    
    .slide-title {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #FFFFFF !important;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    
    .slide-price {
        font-size: 18px;
        margin-bottom: 15px;
        color: #FFFFFF !important;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }
    
    .btn-shop-now {
        background: #daa520;
        color: #FFFFFF !important;
        padding: 12px 30px;
        text-decoration: none;
        border-radius: 5px;
        display: inline-block;
        transition: all 0.3s;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }
    
    .btn-shop-now:hover {
        background: #b8860b;
        transform: translateX(5px);
        color: #FFFFFF !important;
        text-decoration: none;
    }
    
    /* ========== RESPONSIVE - MAIN SLIDER ========== */
    @media (max-width: 992px) {
        .slider-image { height: 400px; }
        .slide-content { bottom: 30px; left: 30px; padding: 20px 25px; max-width: 350px; }
        .slide-title { font-size: 26px; }
        .slide-price { font-size: 16px; }
        .btn-shop-now { padding: 10px 25px; font-size: 14px; }
    }
    
    @media (max-width: 768px) {
        .slider-image { height: 350px; }
        .slide-content { bottom: 20px; left: 20px; padding: 15px 20px; max-width: 280px; }
        .slide-title { font-size: 22px; }
        .slide-price { font-size: 14px; }
        .btn-shop-now { padding: 8px 18px; font-size: 13px; }
    }
    
    @media (max-width: 576px) {
        .slider-image { height: 280px; }
        .slide-content { bottom: 12px; left: 12px; right: 12px; padding: 10px 14px; max-width: 85%; }
        .slide-title { font-size: 16px; }
        .slide-price { font-size: 11px; }
        .btn-shop-now { padding: 5px 12px; font-size: 10px; }
    }
    
    /* ========== CATEGORY ========== */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 30px;
    }
    
    .category-card {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .category-img {
        position: relative;
        overflow: hidden;
        height: 350px;
    }
    
    .category-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    
    .category-card:hover .category-img img {
        transform: scale(1.12);
    }
    
    .category-overlay {
        position: absolute;
        bottom: -100%;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.92), transparent);
        color: white;
        padding: 30px 20px;
        transition: bottom 0.4s ease;
        text-align: center;
    }
    
    .category-card:hover .category-overlay {
        bottom: 0;
    }
    
    .category-title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #FFFFFF !important;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    
    .shop-now {
        display: inline-block;
        color: #FFFFFF !important;
        font-size: 16px;
        border-bottom: 2px solid #daa520;
        padding-bottom: 5px;
        transition: all 0.3s;
    }
    
    .category-card:hover .shop-now {
        letter-spacing: 2px;
    }
    
    @media (max-width: 992px) {
        .category-grid { grid-template-columns: repeat(2, 1fr); }
        .category-img { height: 280px; }
        .category-title { font-size: 22px; }
    }
    
    @media (max-width: 576px) {
        .category-grid { grid-template-columns: 1fr; }
        .category-img { height: 220px; }
        .category-title { font-size: 18px; }
    }
    
    /* ============================================= */
    /* ========== TRENDING SLIDER - FIXED ========== */
    /* ============================================= */
    .trending-slider-wrapper {
        position: relative;
        overflow: hidden;
        padding: 10px 0;
    }
    
    .trending-slider-container {
        display: flex;
        gap: 25px;
        transition: transform 0.8s ease-in-out;
        will-change: transform;
    }
    
    .trending-slide {
        flex: 0 0 calc(25% - 19px);
        min-width: calc(25% - 19px);
    }
    
    /* ===== ATTRACTIVE PRODUCT CARD ===== */
    .product-card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        height: 100%;
        border: 1px solid #f0f0f0;
    }
    
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        border-color: #daa520;
    }
    
    /* ===== PRODUCT IMAGE ===== */
    .product-img {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #f8f8f8;
    }
    
    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    
    .product-card:hover .product-img img {
        transform: scale(1.05);
    }
    
    /* ===== BADGES ===== */
    .sale-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #dc3545;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
    }
    
    .trend-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #ff6b35;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
    }
    
    /* ===== PRODUCT INFO ===== */
    .product-info {
        padding: 16px 18px 20px;
        text-align: center;
    }
    
    .product-name {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
        transition: color 0.3s ease;
        min-height: 44px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
    }
    
    .product-card:hover .product-name {
        color: #daa520;
    }
    
    .product-price {
        margin-bottom: 12px;
    }
    
    .current-price {
        font-size: 18px;
        font-weight: 700;
        color: #daa520;
    }
    
    .old-price {
        font-size: 13px;
        color: #999;
        text-decoration: line-through;
        margin-left: 8px;
    }
    
    .view-details-btn {
        background: #333;
        color: white;
        border: none;
        padding: 7px 22px;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    
    .view-details-btn:hover {
        background: #daa520;
        transform: scale(1.05);
    }
    
    /* ============================================= */
    /* ========== TRENDING SLIDER - RESPONSIVE ========== */
    /* ============================================= */
    
    /* Tablet */
    @media (max-width: 1200px) {
        .trending-slide {
            flex: 0 0 calc(33.33% - 17px);
            min-width: calc(33.33% - 17px);
        }
        .product-img {
            height: 200px;
        }
    }
    
    /* Mobile */
    @media (max-width: 768px) {
        .trending-slide {
            flex: 0 0 calc(50% - 13px);
            min-width: calc(50% - 13px);
        }
        .product-img {
            height: 180px;
        }
        .product-name {
            font-size: 14px;
            min-height: 38px;
        }
        .current-price {
            font-size: 16px;
        }
        .view-details-btn {
            padding: 6px 16px;
            font-size: 12px;
        }
        .product-info {
            padding: 12px 14px 16px;
        }
        .trending-slider-wrapper {
            padding: 5px 0;
        }
    }
    
    /* Small Mobile */
    @media (max-width: 576px) {
        .trending-slide {
            flex: 0 0 100%;
            min-width: 100%;
        }
        .product-img {
            height: 200px;
        }
        .product-name {
            font-size: 15px;
            min-height: 30px;
        }
        .current-price {
            font-size: 18px;
        }
        .product-info {
            padding: 14px 16px 18px;
        }
        .sale-badge,
        .trend-badge {
            font-size: 10px;
            padding: 3px 10px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // =============================================
    // TRENDING SLIDER - ONLY MOVES IF > 1 PRODUCT
    // =============================================
    const sliderContainer = document.getElementById('trendingSlider');
    
    if (sliderContainer) {
        const slides = sliderContainer.querySelectorAll('.trending-slide');
        const totalSlides = slides.length;
        
        console.log('Trending products count:', totalSlides);
        
        // Only initialize slider if there are MORE than 1 products
        if (totalSlides > 1) {
            let currentIndex = 0;
            let autoSlideInterval;
            let slidesToShow = 4;
            
            function getSlidesToShow() {
                const width = window.innerWidth;
                if (width <= 576) return 1;
                if (width <= 768) return 2;
                if (width <= 1200) return 3;
                return 4;
            }
            
            slidesToShow = getSlidesToShow();
            
            // Clone first slides for infinite loop effect
            if (totalSlides > slidesToShow) {
                // Clone first few slides and append at end
                for (let i = 0; i < slidesToShow; i++) {
                    const clone = slides[i].cloneNode(true);
                    sliderContainer.appendChild(clone);
                }
            }
            
            function updateSlider() {
                const slideWidth = slides[0].clientWidth;
                const gap = 25;
                const scrollAmount = currentIndex * (slideWidth + gap);
                sliderContainer.style.transform = 'translateX(-' + scrollAmount + 'px)';
            }
            
            function nextSlide() {
                const totalSlidesWithClones = sliderContainer.querySelectorAll('.trending-slide').length;
                const maxIndex = totalSlidesWithClones - slidesToShow;
                
                if (currentIndex < maxIndex) {
                    currentIndex++;
                } else {
                    // Reset to beginning smoothly
                    currentIndex = 0;
                }
                updateSlider();
            }
            
            function startAutoSlide() {
                if (autoSlideInterval) clearInterval(autoSlideInterval);
                if (totalSlides > slidesToShow) {
                    autoSlideInterval = setInterval(nextSlide, 4000);
                    console.log('Trending slider started - auto-sliding every 4 seconds');
                } else {
                    console.log('Not enough slides to auto-slide');
                }
            }
            
            function stopAutoSlide() {
                if (autoSlideInterval) {
                    clearInterval(autoSlideInterval);
                    autoSlideInterval = null;
                }
            }
            
            // Pause on hover
            const wrapper = document.querySelector('.trending-slider-wrapper');
            if (wrapper) {
                wrapper.addEventListener('mouseenter', stopAutoSlide);
                wrapper.addEventListener('mouseleave', startAutoSlide);
            }
            
            // Handle resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    slidesToShow = getSlidesToShow();
                    updateSlider();
                }, 300);
            });
            
            // Initialize
            setTimeout(updateSlider, 100);
            startAutoSlide();
            
            console.log('Trending slider initialized with', totalSlides, 'products');
        } else {
            console.log('Only 1 trending product - no auto-slide');
            // Center single product
            const wrapper = document.querySelector('.trending-slider-wrapper');
            if (wrapper) {
                wrapper.style.display = 'flex';
                wrapper.style.justifyContent = 'center';
            }
        }
    }
    
    console.log('All sliders initialized!');
});
</script>
@endpush
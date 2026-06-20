@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">{{ $category->name }} Collection</h3>
                        <span class="bz-breadcrumb-content-subtitle">
                            Explore our latest designs in {{ $category->name }}.
                        </span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>{{ $category->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="shop-area pt-60 pb-60">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4">
                <div class="bz-shop-sidebar mb-40">
                    
                    <div class="bz-shop-sidebar-categories mb-30">
                        <h3 class="bz-shop-sidebar-categories-title d-inline-block">Browse Categories</h3>
                        <div class="bz-shop-sidebar-categories-list">
                            <ul>
                                @foreach($globalCategories as $cat)
                                    <li>
                                        <a href="{{ route('category.view', $cat->slug) }}" 
                                           class="{{ $cat->id == $category->id ? 'text-danger fw-bold' : '' }}">
                                            {{ $cat->name }}
                                        </a>
                                        
                                        @if($cat->children->count() > 0)
                                            <ul style="padding-left: 15px; margin-bottom: 10px;">
                                                @foreach($cat->children as $child)
                                                    <li>
                                                        <a href="{{ route('category.view', $child->slug) }}" style="font-size: 13px; color: #666;">
                                                            - {{ $child->name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="bz-shop-sidebar-price mb-30">
                        <h3 class="bz-shop-sidebar-price-title d-inline-block mb-30">Price Filter</h3>
                        <div class="slider-range-amount">
                            <input type="range" class="form-range" min="0" max="10000" id="customRange">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Products -->
            <div class="col-xl-9 col-lg-8">
                
                <div class="bz-shop-topbar-filter-wrapper mb-40">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span class="bz-shop-topbar-left-text">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} results</span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <select class="form-select w-auto d-inline-block">
                                <option>Default Sorting</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="shop-grid-product-tab-wrapper">
                    <div class="row">
                        
                        @forelse($products as $product)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-6">
                            <div class="bz-season-item mb-40">
                                <div class="bz-season-item-wrapper position-relative">
                                    
                                    <div class="bz-season-item-img w_img">
                                        <a href="{{ route('shopdetails', $product->id) }}">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-grid-image">
                                        </a>
                                        
                                        @if($product->sale_price)
                                            <span class="sale">Sale</span>
                                        @elseif($product->is_trending)
                                            <span class="trend">Trending</span>
                                        @endif
                                    </div>
                                    
                                    <div class="bz-season-item-hover-wrapper">
                                        <div class="bz-season-item-hover">
                                            <div class="bz-season-item-hover-cart">
                                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" style="background:none; border:none; color:white; font-weight:bold; cursor:pointer;">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bz-season-item-content pt-20">
                                    <h4 class="bz-season-item-content-title">
                                        <a href="{{ route('shopdetails', $product->id) }}">{{ $product->name }}</a>
                                    </h4>
                                    
                                    <span class="price-bottom">
                                        @if($product->sale_price)
                                            <del class="text-muted mr-2">${{ $product->price }}</del>
                                            <span class="text-danger">${{ $product->sale_price }}</span>
                                        @else
                                            ${{ $product->price }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <h3>No products found in this category.</h3>
                                <p>Try checking other categories.</p>
                                <a href="{{ route('shop') }}" class="btn btn-dark mt-3">View All Products</a>
                            </div>
                        @endforelse

                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="bz-shop-paginate mt-15 text-center">
                                {{ $products->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
</div>

@stop

@push('styles')
<style>
    /* ============================================= */
    /* ========== BREADCRUMB RESPONSIVE ========== */
    /* ============================================= */
    .breadcrumb-area {
        padding: 30px 0;
        background: #f8f8f8;
    }
    
    .bz-breadcrumb-wrap {
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .bz-breadcrumb-content-title {
        font-size: 28px;
        margin-bottom: 5px;
    }
    
    .bz-breadcrumb-content-subtitle {
        font-size: 14px;
        color: #666;
    }
    
    @media (max-width: 768px) {
        .breadcrumb-area {
            padding: 20px 0;
        }
        .bz-breadcrumb-content-title {
            font-size: 22px;
        }
        .bz-breadcrumb-content-subtitle {
            font-size: 13px;
        }
        .bz-breadcrumb-wrap {
            flex-direction: column;
            text-align: center;
        }
    }
    
    @media (max-width: 576px) {
        .bz-breadcrumb-content-title {
            font-size: 18px;
        }
        .bz-breadcrumb-content-subtitle {
            font-size: 12px;
        }
    }
    
    /* ============================================= */
    /* ========== PRODUCT GRID - RESPONSIVE ========== */
    /* ============================================= */
    .shop-area {
        padding-top: 40px;
        padding-bottom: 40px;
    }
    
    /* Product Image */
    .product-grid-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
    }
    
    /* Product Card */
    .bz-season-item {
        transition: all 0.3s ease;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .bz-season-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.10);
    }
    
    .bz-season-item-img {
        position: relative;
        overflow: hidden;
    }
    
    .bz-season-item-img img {
        transition: transform 0.5s ease;
    }
    
    .bz-season-item:hover .bz-season-item-img img {
        transform: scale(1.05);
    }
    
    /* Badges */
    .sale, .trend {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #fff;
        z-index: 5;
    }
    
    .sale {
        background: #dc3545;
    }
    
    .trend {
        background: #ff6b35;
    }
    
    /* Product Title */
    .bz-season-item-content-title {
        font-size: 16px;
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .bz-season-item-content-title a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s ease;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 44px;
    }
    
    .bz-season-item-content-title a:hover {
        color: #daa520;
    }
    
    /* Price */
    .price-bottom {
        font-size: 16px;
        font-weight: 700;
        color: #daa520;
    }
    
    .price-bottom del {
        font-weight: 400;
        color: #999;
        margin-right: 8px;
    }
    
    .price-bottom .text-danger {
        color: #dc3545 !important;
    }
    
    /* Hover Add to Cart */
    .bz-season-item-hover-wrapper {
        position: absolute;
        bottom: -50px;
        left: 0;
        right: 0;
        transition: bottom 0.3s ease;
        z-index: 10;
    }
    
    .bz-season-item:hover .bz-season-item-hover-wrapper {
        bottom: 0;
    }
    
    .bz-season-item-hover {
        background: rgba(0, 0, 0, 0.7);
        padding: 10px;
        text-align: center;
    }
    
    .bz-season-item-hover-cart button {
        background: #daa520 !important;
        padding: 8px 20px !important;
        border-radius: 4px !important;
        font-size: 14px !important;
        transition: background 0.3s ease !important;
        width: 100%;
    }
    
    .bz-season-item-hover-cart button:hover {
        background: #b8860b !important;
    }
    
    /* ============================================= */
    /* ========== RESPONSIVE BREAKPOINTS ========== */
    /* ============================================= */
    
    /* Large Desktop */
    @media (min-width: 1200px) {
        .product-grid-image {
            height: 300px;
        }
    }
    
    /* Desktop / Tablet */
    @media (max-width: 1199px) {
        .product-grid-image {
            height: 250px;
        }
    }
    
    /* Tablet */
    @media (max-width: 991px) {
        .product-grid-image {
            height: 220px;
        }
        .bz-season-item-content-title {
            font-size: 15px;
        }
        .price-bottom {
            font-size: 15px;
        }
        .shop-area {
            padding-top: 30px;
            padding-bottom: 30px;
        }
    }
    
    /* Mobile */
    @media (max-width: 768px) {
        .product-grid-image {
            height: 180px;
        }
        .bz-season-item-content-title {
            font-size: 14px;
        }
        .bz-season-item-content-title a {
            height: 38px;
        }
        .price-bottom {
            font-size: 14px;
        }
        .sale, .trend {
            font-size: 10px;
            padding: 3px 10px;
            top: 8px;
            left: 8px;
        }
        .bz-season-item-hover-cart button {
            font-size: 12px !important;
            padding: 6px 15px !important;
        }
        .bz-season-item-content {
            padding-top: 12px !important;
        }
        .bz-shop-topbar-left-text {
            font-size: 13px;
        }
        .bz-shop-topbar-filter-wrapper .form-select {
            font-size: 13px;
            padding: 5px 10px;
        }
    }
    
    /* Small Mobile */
    @media (max-width: 576px) {
        .product-grid-image {
            height: 150px;
        }
        .bz-season-item-content-title {
            font-size: 13px;
        }
        .bz-season-item-content-title a {
            height: 34px;
        }
        .price-bottom {
            font-size: 13px;
        }
        .bz-season-item {
            margin-bottom: 20px !important;
        }
        .bz-season-item-content {
            padding-top: 10px !important;
            padding-left: 8px;
            padding-right: 8px;
        }
        .sale, .trend {
            font-size: 9px;
            padding: 2px 8px;
            top: 6px;
            left: 6px;
        }
        .bz-shop-topbar-filter-wrapper {
            margin-bottom: 20px !important;
        }
        .bz-shop-topbar-left-text {
            font-size: 12px;
            display: block;
            text-align: center;
            margin-bottom: 8px;
        }
        .bz-shop-topbar-filter-wrapper .row {
            text-align: center;
        }
        .bz-shop-topbar-filter-wrapper .col-md-6 {
            text-align: center !important;
        }
        .bz-shop-topbar-filter-wrapper .form-select {
            font-size: 12px;
            width: 100% !important;
            padding: 6px 12px;
        }
        .bz-shop-paginate {
            margin-top: 10px;
        }
        .bz-shop-paginate .pagination {
            justify-content: center;
            flex-wrap: wrap;
        }
        .bz-shop-paginate .pagination .page-link {
            padding: 5px 10px;
            font-size: 12px;
        }
        .shop-area {
            padding-top: 20px;
            padding-bottom: 20px;
        }
    }
    
    /* Extra Small Mobile */
    @media (max-width: 400px) {
        .product-grid-image {
            height: 130px;
        }
        .bz-season-item-content-title {
            font-size: 12px;
        }
        .bz-season-item-content-title a {
            height: 30px;
        }
        .price-bottom {
            font-size: 12px;
        }
        .sale, .trend {
            font-size: 8px;
            padding: 2px 6px;
            top: 4px;
            left: 4px;
        }
        .bz-season-item-hover-cart button {
            font-size: 10px !important;
            padding: 4px 10px !important;
        }
        .bz-season-item-content {
            padding-top: 8px !important;
            padding-left: 5px;
            padding-right: 5px;
        }
        .bz-season-item {
            margin-bottom: 15px !important;
        }
        .bz-shop-topbar-left-text {
            font-size: 11px;
        }
    }
    
    /* ============================================= */
    /* ========== SIDEBAR RESPONSIVE ========== */
    /* ============================================= */
    @media (max-width: 991px) {
        .bz-shop-sidebar {
            margin-bottom: 20px;
        }
        .bz-shop-sidebar-categories-title {
            font-size: 18px;
        }
    }
    
    @media (max-width: 576px) {
        .bz-shop-sidebar-categories-title {
            font-size: 16px;
        }
        .bz-shop-sidebar-categories-list ul li a {
            font-size: 14px;
        }
        .bz-shop-sidebar-price-title {
            font-size: 16px;
        }
    }
</style>
@endpush
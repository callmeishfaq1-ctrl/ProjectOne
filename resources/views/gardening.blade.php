@extends('layouts.app')

@section('content')

<style>
    /* Force consistent colors */
    .gardening-page-wrap, .gardening-page-wrap * {
        color: #000000 !important;
    }

    .gardening-page-wrap a:hover {
        color: #daa520 !important; /* Gold on hover */
    }

    /* Price Styling - Forced Pound Display */
    .price-gold {
        color: #daa520 !important; /* Gold for Sale Price */
        font-weight: bold;
        font-size: 1.1rem;
    }

    .price-old {
        color: #888888 !important;
        text-decoration: line-through;
        margin-right: 8px;
        font-size: 0.9rem;
    }

    .price-standard {
        font-weight: bold;
        color: #000000 !important;
        font-size: 1.1rem;
    }

    /* Badge Styling */
    .sale-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #daa520;
        color: #fff !important;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: bold;
        z-index: 2;
    }
</style>

<div class="gardening-page-wrap">
    <div class="breadcrumb-area bg-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                        <div class="bz-breadcrumb-content">
                            <h3 class="bz-breadcrumb-content-title">Gardening Collection</h3>
                            <span class="bz-breadcrumb-content-subtitle">Explore our gardening essentials.</span>
                        </div>
                        <div class="bz-breadcrumb-list">
                            <a href="{{ route('welcome') }}">Home</a>
                            <span class="mx-2">/</span>
                            <span>Gardening</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shop-area pt-60 pb-60">
        <div class="container">
            <div class="row">
                @if($products->isEmpty())
                    <div class="col-12 text-center py-5">
                        <h3>No products found in this category yet.</h3>
                        <p>Please add products from Admin Panel with Category 'Gardening'.</p>
                    </div>
                @else
                    @foreach($products as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="bz-season-item mb-40">
                            <div class="bz-season-item-wrapper position-relative">
                                
                                <div class="bz-season-item-img w_img">
                                    <a href="{{ route('product.details', $product->id) }}">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height:350px; width:100%; object-fit:cover;">
                                    </a>
                                    
                                    @if($product->sale_price)
                                        <span class="sale-badge">SALE</span>
                                    @endif
                                </div>
                                
                                <div class="bz-season-item-hover-wrapper">
                                    <div class="bz-season-item-hover">
                                        <div class="bz-season-item-hover-cart d-flex gap-2 justify-content-center">
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-sm btn-dark text-white px-3">
                                                    Add to Cart
                                                </button>
                                            </form>

                                            <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-sm btn-outline-danger" title="Add to Wishlist">
                                                <i class="far fa-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bz-season-item-content pt-20 text-center">
                                <h4>
                                    <a href="{{ route('product.details', $product->id) }}">{{ $product->name }}</a>
                                </h4>
                                
                                <div class="price-bottom mt-2">
                                    @if($product->sale_price)
                                        <span class="price-old">£{{ number_format((float)$product->price, 2) }}</span>
                                        <span class="price-gold">£{{ number_format((float)$product->sale_price, 2) }}</span>
                                    @else
                                        <span class="price-standard">£{{ number_format((float)$product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
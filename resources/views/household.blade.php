@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Household Collection</h3>
                        <span class="bz-breadcrumb-content-subtitle">Explore our household essentials.</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Household</span>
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
                    <p>Please add products from Admin Panel with Category 'Household'.</p>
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
                                    <span class="sale">Sale</span>
                                @elseif($product->is_trending)
                                    <span class="trend">New</span>
                                @endif
                            </div>
                            
                            <div class="bz-season-item-hover-wrapper">
                                <div class="bz-season-item-hover">
                                    <div class="bz-season-item-hover-cart d-flex gap-2 justify-content-center">
    
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-sm btn-dark text-white">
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

                        <div class="bz-season-item-content pt-20">
                            <h4>
                                <a href="{{ route('product.details', $product->id) }}">{{ $product->name }}</a>
                            </h4>
                            
                            <span class="price-bottom">
                                @if($product->sale_price)
                                    <del class="text-muted mr-2">Rs. {{ number_format($product->price) }}</del>
                                    <span class="text-danger fw-bold">Rs. {{ number_format($product->sale_price) }}</span>
                                @else
                                    <span class="fw-bold">Rs. {{ number_format($product->price) }}</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

    </div>
</div>

@endsection
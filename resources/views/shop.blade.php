@extends('layouts.app')

@section('content')

<style>
    /* Force all text to black and font to standard */
    .shop-container, .shop-container * {
        color: #000 !important;
        font-family: 'Arial', sans-serif;
    }

    .product-card {
        margin-bottom: 30px;
        text-align: center;
    }

    .product-img-link img {
        width: 100%;
        height: auto;
        border-radius: 4px;
    }

    /* Price Styling - Forced Pound Display */
    .price-wrapper {
        margin: 10px 0;
        font-size: 1.1rem;
    }

    .text-gold {
        color: #daa520 !important; /* Matches your details page */
        font-weight: bold;
    }

    .text-muted-strike {
        color: #888 !important;
        text-decoration: line-through;
        font-size: 0.9rem;
        margin-left: 5px;
    }

    .text-bold {
        font-weight: bold;
    }

    .btn-buy {
        background: #000;
        color: #fff !important;
        padding: 8px 20px;
        text-transform: uppercase;
        border: none;
        width: 100%;
        margin-top: 10px;
    }
</style>

<div class="shop-container">
    <div class="container py-5">
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 col-sm-6">
                    <div class="product-card">
                        <a href="{{ route('product.details', $product->id) }}" class="product-img-link">
                            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}">
                        </a>

                        <h6 class="mt-3">
                            <a href="{{ route('product.details', $product->id) }}">
                                {{ $product->name }}
                            </a>
                        </h6>

                        <div class="price-wrapper">
                            @if($product->has_discount)
                                {{-- Display Sale Price in Gold --}}
                                <span class="text-gold">£{{ number_format((float)$product->price, 2) }}</span>
                                <span class="text-muted-strike">£{{ number_format((float)$product->compare_price, 2) }}</span>
                            @else
                                {{-- Display Regular Price in Black --}}
                                <span class="text-bold">£{{ number_format((float)$product->price, 2) }}</span>
                            @endif
                        </div>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn-buy">Add to Cart</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
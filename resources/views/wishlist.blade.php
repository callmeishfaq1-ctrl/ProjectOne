@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">My Wishlist</h3>
                        <span class="bz-breadcrumb-content-subtitle">
                            Your favorite items collection
                        </span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Wishlist</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="cart-area pt-100 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                
                @if($products->isEmpty())
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="far fa-heart fa-3x text-muted"></i>
                        </div>
                        <h3>Your wishlist is currently empty!</h3>
                        <p class="mb-4">Browse our shop and find items you love.</p>
                        <a href="{{ route('shop') }}" class="btn btn-dark">Start Shopping</a>
                    </div>
                
                @else
                <div class="table-content table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Stock Status</th>
                                    <th>Add to Cart</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td class="product-thumbnail">
                                        <a href="{{ route('product.details', $product->id) }}">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                                        </a>
                                    </td>

                                    <td class="product-name">
                                        <a href="{{ route('product.details', $product->id) }}" class="text-dark fw-bold text-decoration-none">
                                            {{ $product->name }}
                                        </a>
                                    </td>

                                    <td class="product-price">
                                        @if($product->sale_price)
                                            <span class="amount text-danger fw-bold">Rs. {{ number_format($product->sale_price) }}</span>
                                            <br>
                                            <del class="text-muted small">Rs. {{ number_format($product->price) }}</del>
                                        @else
                                            <span class="amount fw-bold">Rs. {{ number_format($product->price) }}</span>
                                        @endif
                                    </td>

                                    <td class="product-stock-status">
                                        @if($product->stock_quantity > 0)
                                            <span class="badge bg-success">In Stock</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>

                                    <td class="product-add-to-cart">
                                        @if($product->stock_quantity > 0)
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-dark btn-sm">Add to Cart</button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Sold Out</button>
                                        @endif
                                    </td>

                                    <td class="product-remove">
                                        <a href="{{ route('wishlist.remove', $product->id) }}" class="text-danger" title="Remove from Wishlist">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
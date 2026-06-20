@php
    if(session('cart')) {
        echo "<!-- Cart Debug: " . json_encode(session('cart')) . " -->";
    }
@endphp

@extends('layouts.app')
@section('content')

<!-- breadcrumb area start -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Your Shopping Cart</h3>
                        <span class="bz-breadcrumb-content-subtitle">
                            Quality home products delivered to your doorstep
                        </span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb area end -->

<!-- cart area start -->
<div class="cart-area pt-60 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-12 mb-30">
                <div class="bz-shopping-cart-table cart-page table-full mb-20">
                    @if(session('cart') && count(session('cart')) > 0)
                        <!-- Desktop Table View -->
                        <div class="desktop-cart-view d-none d-md-block">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $subtotal = 0; @endphp
                                    @foreach(session('cart') as $id => $details)
                                        @php 
                                            $itemTotal = $details['price'] * $details['quantity'];
                                            $subtotal += $itemTotal;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="bz-shopping-cart-product-box">
                                                    <div class="image">
                                                        <img src="{{ asset('storage/' . $details['image']) }}" 
                                                             alt="{{ $details['name'] }}" 
                                                             width="80">
                                                    </div>
                                                    <div class="title-wrap">
                                                        <h4 class="title">{{ $details['name'] }}</h4>
                                                        <small>SKU: {{ $id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="bz-product-cart-price">
                                                    <span>£{{ number_format($details['price'], 2) }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="quantity-control">
                                                    <form method="POST" action="{{ route('cart.update') }}" style="display: inline;">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $id }}">
                                                        <input type="hidden" name="type" value="minus">
                                                        <button type="submit" class="qty-btn" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <span class="qty-display">{{ $details['quantity'] }}</span>
                                                    
                                                    <form method="POST" action="{{ route('cart.update') }}" style="display: inline;">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $id }}">
                                                        <input type="hidden" name="type" value="plus">
                                                        <button type="submit" class="qty-btn">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="bz-product-cart-price">
                                                    <span>£{{ number_format($itemTotal, 2) }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Mobile Card View -->
                        <div class="mobile-cart-view d-block d-md-none">
                            @foreach(session('cart') as $id => $details)
                                @php 
                                    $itemTotal = $details['price'] * $details['quantity'];
                                @endphp
                                <div class="cart-item-card">
                                    <div class="cart-item-image">
                                        <img src="{{ asset('storage/' . $details['image']) }}" 
                                             alt="{{ $details['name'] }}">
                                    </div>
                                    <div class="cart-item-details">
                                        <h5 class="cart-item-title">{{ $details['name'] }}</h5>
                                        <p class="cart-item-sku">SKU: {{ $id }}</p>
                                        <div class="cart-item-price">
                                            <span class="price-label">Price:</span>
                                            <span class="price-value">£{{ number_format($details['price'], 2) }}</span>
                                        </div>
                                        <div class="cart-item-quantity">
                                            <span class="quantity-label">Quantity:</span>
                                            <div class="quantity-control-mobile">
                                                <form method="POST" action="{{ route('cart.update') }}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $id }}">
                                                    <input type="hidden" name="type" value="minus">
                                                    <button type="submit" class="qty-btn-mobile" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                </form>
                                                <span class="qty-display-mobile">{{ $details['quantity'] }}</span>
                                                <form method="POST" action="{{ route('cart.update') }}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $id }}">
                                                    <input type="hidden" name="type" value="plus">
                                                    <button type="submit" class="qty-btn-mobile">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="cart-item-subtotal">
                                            <span class="subtotal-label">Subtotal:</span>
                                            <span class="subtotal-value">£{{ number_format($itemTotal, 2) }}</span>
                                        </div>
                                        <div class="cart-item-action">
                                            <a href="{{ route('cart.remove', $id) }}" class="btn-remove" onclick="return confirm('Remove this item from cart?')">
                                                <i class="fas fa-trash-alt"></i> Remove
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="cart-actions mt-30 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <a href="{{ route('shop') }}" class="btn btn-dark">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                            <a href="{{ route('cart.clear') }}" class="btn btn-danger" onclick="return confirm('Clear entire cart?')">
                                <i class="fas fa-trash-alt me-2"></i>Clear Cart
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-cart-message">
                                <i class="fal fa-shopping-cart fa-3x mb-3" style="color: #ddd;"></i>
                                <h5>Your cart is empty</h5>
                                <p class="text-muted">Looks like you haven't added any products yet.</p>
                                <a href="{{ route('shop') }}" class="btn btn-dark mt-3">
                                    <i class="fas fa-store me-2"></i>Start Shopping
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            @if(session('cart') && count(session('cart')) > 0)
            <div class="col-xl-4 col-lg-12">
                <div class="bz-cart-total-box-wrapper">
                    <h4 class="bz-cart-total-box-title">Order Summary</h4>
                    <div class="bz-cart-total-box-inner-box">
                        <ul>
                            <li class="b-bottom">
                                <span class="cart-total-label">Subtotal</span>
                                <span class="cart-total-value">£{{ number_format($subtotal, 2) }}</span>
                            </li>
                            
                            <li class="delivery-options b-bottom">
                                <span class="cart-total-label">Delivery Method</span>
                                <div class="delivery-methods mt-2">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="delivery" id="standard-delivery" checked>
                                        <label class="form-check-label w-100" for="standard-delivery">
                                            <div class="delivery-option-content">
                                                <div>
                                                    <strong>Standard Delivery</strong>
                                                    <div class="text-muted small">
                                                        Royal Mail 48hrs
                                                        @if($subtotal >= 30)
                                                            <span class="text-success"> - FREE</span>
                                                        @else
                                                            <span> - £3.99</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <span>
                                                    @if($subtotal >= 30)
                                                        FREE
                                                    @else
                                                        £3.99
                                                    @endif
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery" id="express-delivery">
                                        <label class="form-check-label w-100" for="express-delivery">
                                            <div class="delivery-option-content">
                                                <div>
                                                    <strong>Express Delivery</strong>
                                                    <div class="text-muted small">
                                                        Royal Mail 24hrs
                                                        @if($subtotal >= 75)
                                                            <span class="text-success"> - FREE</span>
                                                        @else
                                                            <span> - £6.99</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <span>
                                                    @if($subtotal >= 75)
                                                        FREE
                                                    @else
                                                        £6.99
                                                    @endif
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </li>
                            
                            <li class="shipping-cost b-bottom">
                                <span class="cart-total-label">Shipping Cost</span>
                                <span class="cart-total-value">£<span id="shipping-cost">
                                    @if($subtotal >= 30)
                                        0.00
                                    @else
                                        3.99
                                    @endif
                                </span></span>
                            </li>
                            
                            @php
                                $shipping = $subtotal >= 30 ? 0 : 3.99;
                                $total = $subtotal + $shipping;
                            @endphp
                            
                            <li class="b-top total-row">
                                <span class="cart-total-label fw-bold">Total</span>
                                <span class="cart-total-value fw-bold fs-5">£{{ number_format($total, 2) }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="cart-total-button">
                        <a href="{{ route('checkout') }}" class="cart-total-btn w-100 text-center">Proceed To Checkout</a>
                    </div>
                    
                    <div class="delivery-info-box mt-4 p-3 border rounded">
                        <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Delivery Information</h6>
                        <div class="standard-delivery-info">
                            <p class="mb-1 small"><strong>Standard Delivery:</strong> 
                                @if($subtotal >= 30)
                                    <span class="text-success">FREE</span>
                                @else
                                    £3.99
                                @endif
                                - 2-3 working days
                            </p>
                        </div>
                        <div class="express-delivery-info">
                            <p class="mb-0 small"><strong>Express Delivery:</strong> 
                                @if($subtotal >= 75)
                                    <span class="text-success">FREE</span>
                                @else
                                    £6.99
                                @endif
                                - Next working day
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
<!-- cart area end -->

@stop

@section('styles')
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
/* ========== DESKTOP TABLE STYLES ========== */
/* ============================================= */
.table {
    width: 100%;
    margin-bottom: 1rem;
    background-color: transparent;
}

.table th {
    padding: 12px;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    font-size: 14px;
}

.table td {
    padding: 15px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #dee2e6;
}

/* ============================================= */
/* ========== QUANTITY CONTROL DESKTOP ========== */
/* ============================================= */
.quantity-control {
    display: inline-flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
    background: #fff;
}

.qty-btn {
    background: #000;
    color: white;
    border: none;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
    font-size: 14px;
}

.qty-btn:hover:not(:disabled) {
    background: #daa520;
    color: #000;
}

.qty-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.qty-display {
    width: 40px;
    text-align: center;
    font-weight: 600;
    background: #fff;
    font-size: 14px;
}

/* ============================================= */
/* ========== MOBILE CARD VIEW ========== */
/* ============================================= */
.mobile-cart-view {
    display: none;
}

.cart-item-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    margin-bottom: 15px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.cart-item-image {
    width: 120px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
    flex-shrink: 0;
}

.cart-item-image img {
    max-width: 100%;
    height: auto;
    max-height: 100px;
    object-fit: contain;
}

.cart-item-details {
    flex: 1;
    padding: 12px 15px;
}

.cart-item-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 3px;
    color: #000;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.cart-item-sku {
    font-size: 11px;
    color: #666;
    margin-bottom: 8px;
}

.cart-item-price,
.cart-item-subtotal {
    display: flex;
    justify-content: space-between;
    margin-bottom: 6px;
    font-size: 13px;
}

.price-label,
.subtotal-label {
    color: #666;
}

.price-value,
.subtotal-value {
    font-weight: 600;
    color: #000;
}

.cart-item-quantity {
    margin-bottom: 8px;
}

.quantity-label {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
}

.quantity-control-mobile {
    display: inline-flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 6px;
    overflow: hidden;
    background: #fff;
}

.qty-btn-mobile {
    background: #000;
    color: white;
    border: none;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 12px;
}

.qty-btn-mobile:hover:not(:disabled) {
    background: #daa520;
    color: #000;
}

.qty-btn-mobile:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.qty-display-mobile {
    width: 45px;
    text-align: center;
    font-weight: 600;
    background: #fff;
    font-size: 14px;
}

.cart-item-action {
    margin-top: 8px;
    text-align: right;
}

.btn-remove {
    color: #dc3545;
    font-size: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.btn-remove:hover {
    color: #c82333;
    background: #fff5f5;
    text-decoration: none;
}

/* ============================================= */
/* ========== BUTTON STYLES ========== */
/* ============================================= */
.btn-dark {
    background: #000 !important;
    border-color: #000 !important;
    color: #fff !important;
    transition: all 0.3s ease !important;
    padding: 10px 25px;
    border-radius: 8px;
    font-size: 14px;
}

.btn-dark:hover {
    background: #daa520 !important;
    border-color: #daa520 !important;
    color: #000 !important;
}

.btn-danger {
    background: #dc3545;
    border-color: #dc3545;
    padding: 10px 25px;
    border-radius: 8px;
    transition: all 0.3s ease;
    color: #fff;
    font-size: 14px;
}

.btn-danger:hover {
    background: #c82333;
    border-color: #bd2130;
    color: #fff;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
    border-radius: 4px;
}

/* ============================================= */
/* ========== ORDER SUMMARY ========== */
/* ============================================= */
.bz-cart-total-box-wrapper {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.bz-cart-total-box-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #daa520;
}

.bz-cart-total-box-inner-box ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.bz-cart-total-box-inner-box ul li {
    padding: 12px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.b-bottom {
    border-bottom: 1px solid #eee;
}

.b-top {
    border-top: 2px solid #000;
}

.cart-total-label {
    font-weight: 500;
    color: #666;
    font-size: 14px;
}

.cart-total-value {
    font-weight: 600;
    color: #000;
    font-size: 14px;
}

.total-row {
    padding-top: 15px;
    margin-top: 10px;
}

.total-row .cart-total-label,
.total-row .cart-total-value {
    font-size: 18px;
}

.delivery-option-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 5px 0;
}

.delivery-option-content strong {
    font-size: 14px;
}

.delivery-option-content .small {
    font-size: 12px;
}

.cart-total-btn {
    background: #000;
    color: #fff;
    border: 2px solid #000;
    padding: 14px 20px;
    font-weight: 600;
    font-size: 16px;
    display: block;
    transition: all 0.3s ease;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    margin-top: 15px;
}

.cart-total-btn:hover {
    background: #daa520;
    color: #000;
    border-color: #daa520;
    text-decoration: none;
}

.delivery-info-box {
    border: 1px solid #ddd;
    background: #f8f9fa;
    border-radius: 8px;
}

.delivery-info-box h6 {
    font-size: 14px;
}

.delivery-info-box .small {
    font-size: 12px;
}

/* ============================================= */
/* ========== RESPONSIVE BREAKPOINTS ========== */
/* ============================================= */

/* Tablet */
@media (max-width: 991px) {
    .cart-area {
        padding-top: 40px;
        padding-bottom: 40px;
    }
    
    .bz-cart-total-box-wrapper {
        padding: 20px;
    }
}

/* Mobile */
@media (max-width: 768px) {
    .cart-area {
        padding-top: 30px;
        padding-bottom: 30px;
    }
    
    .desktop-cart-view {
        display: none !important;
    }
    
    .mobile-cart-view {
        display: block !important;
    }
    
    .cart-actions {
        flex-direction: column;
        gap: 10px !important;
    }
    
    .cart-actions .btn {
        width: 100%;
        text-align: center;
        justify-content: center;
    }
    
    .bz-cart-total-box-wrapper {
        margin-left: 0 !important;
        margin-top: 0;
    }
    
    .delivery-option-content {
        flex-direction: column;
        text-align: left;
        align-items: flex-start;
        gap: 3px;
    }
    
    .cart-item-image {
        width: 100px;
    }
    
    .cart-item-title {
        font-size: 13px;
    }
    
    .cart-item-price,
    .cart-item-subtotal {
        font-size: 12px;
    }
    
    .bz-cart-total-box-title {
        font-size: 16px;
    }
    
    .total-row .cart-total-label,
    .total-row .cart-total-value {
        font-size: 16px;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .cart-area {
        padding-top: 20px;
        padding-bottom: 20px;
    }
    
    .cart-item-card {
        flex-direction: column;
        border-radius: 10px;
        margin-bottom: 12px;
    }
    
    .cart-item-image {
        width: 100%;
        padding: 15px;
        max-height: 150px;
    }
    
    .cart-item-image img {
        max-height: 100px;
    }
    
    .cart-item-details {
        padding: 12px 15px 15px;
    }
    
    .cart-item-title {
        font-size: 14px;
    }
    
    .cart-item-sku {
        font-size: 10px;
    }
    
    .cart-item-price,
    .cart-item-subtotal {
        font-size: 13px;
    }
    
    .qty-btn-mobile {
        width: 32px;
        height: 32px;
        font-size: 11px;
    }
    
    .qty-display-mobile {
        width: 38px;
        font-size: 13px;
    }
    
    .cart-total-btn {
        padding: 12px;
        font-size: 14px;
    }
    
    .btn-dark,
    .btn-danger {
        padding: 10px 15px;
        font-size: 13px;
    }
    
    .bz-cart-total-box-wrapper {
        padding: 15px;
    }
    
    .bz-cart-total-box-inner-box ul li {
        padding: 8px 0;
    }
    
    .cart-total-label,
    .cart-total-value {
        font-size: 13px;
    }
    
    .total-row .cart-total-label,
    .total-row .cart-total-value {
        font-size: 15px;
    }
    
    .delivery-option-content strong {
        font-size: 13px;
    }
    
    .delivery-option-content .small {
        font-size: 11px;
    }
    
    .delivery-info-box {
        padding: 12px !important;
    }
    
    .delivery-info-box h6 {
        font-size: 13px;
    }
    
    .delivery-info-box .small {
        font-size: 11px;
    }
    
    .empty-cart-message h5 {
        font-size: 16px;
    }
    
    .empty-cart-message p {
        font-size: 13px;
    }
    
    .form-check {
        padding-left: 30px;
    }
    
    .form-check-input {
        margin-left: -25px;
    }
}

/* Extra Small Mobile */
@media (max-width: 360px) {
    .cart-item-image {
        padding: 10px;
        max-height: 120px;
    }
    
    .cart-item-image img {
        max-height: 80px;
    }
    
    .cart-item-title {
        font-size: 13px;
    }
    
    .cart-item-price,
    .cart-item-subtotal {
        font-size: 12px;
    }
    
    .qty-btn-mobile {
        width: 28px;
        height: 28px;
        font-size: 10px;
    }
    
    .qty-display-mobile {
        width: 32px;
        font-size: 12px;
    }
    
    .btn-remove {
        font-size: 11px;
    }
    
    .cart-total-btn {
        font-size: 13px;
        padding: 10px;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Cart page loaded');
    
    // Quantity buttons loading state
    document.querySelectorAll('.qty-btn, .qty-btn-mobile').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if(form) {
                this.disabled = true;
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                form.submit();
                
                // Restore after timeout
                setTimeout(() => {
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                }, 2000);
            }
        });
    });
    
    // Disable minus button when quantity is 1
    document.querySelectorAll('.qty-display, .qty-display-mobile').forEach(display => {
        const qty = parseInt(display.textContent);
        const parent = display.closest('.quantity-control, .quantity-control-mobile');
        if(parent && qty <= 1) {
            const minusBtn = parent.querySelector('.qty-btn, .qty-btn-mobile');
            if(minusBtn) minusBtn.disabled = true;
        }
    });
    
    // Delivery option change
    document.querySelectorAll('input[name="delivery"]').forEach(radio => {
        radio.addEventListener('change', function() {
            updateShippingCost();
        });
    });
    
    function updateShippingCost() {
        const subtotal = parseFloat({{ $subtotal ?? 0 }});
        const standardRadio = document.getElementById('standard-delivery');
        let shipping = 0;
        
        if(standardRadio && standardRadio.checked) {
            shipping = subtotal >= 30 ? 0 : 3.99;
        } else {
            shipping = subtotal >= 75 ? 0 : 6.99;
        }
        
        const shippingElement = document.getElementById('shipping-cost');
        if(shippingElement) {
            shippingElement.textContent = shipping.toFixed(2);
            
            const total = subtotal + shipping;
            const totalElements = document.querySelectorAll('.total-row .cart-total-value');
            totalElements.forEach(element => {
                if(element.textContent.includes('£')) {
                    element.textContent = '£' + total.toFixed(2);
                }
            });
        }
    }
});
</script>
@endsection
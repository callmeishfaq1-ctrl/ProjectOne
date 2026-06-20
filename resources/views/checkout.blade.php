@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('cart') }}" class="text-decoration-none text-dark me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">Checkout</h2>
                <div class="ms-auto">
                    <span class="badge" style="background-color: #333; color: white; padding: 6px 12px; border-radius: 2px;">Home Spired</span>
                </div>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>
    
    @php
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Shipping calculation based on your shipping page
        if ($subtotal >= 39.99) {
            $standardShipping = 0; // FREE over £39.99
        } else {
            $standardShipping = 3.99; // £3.99 under £39.99
        }
        
        if ($subtotal >= 75) {
            $nextDayShipping = 0; // FREE over £75
        } else {
            $nextDayShipping = 6.99; // £6.99 under £75
        }
        
        $discount = session()->has('discount_code') && session('discount_code') === 'WELCOME10' ? $subtotal * 0.10 : 0;
        $grandTotal = $subtotal + $standardShipping - $discount;
    @endphp
    
    @if(count($cart) > 0)
    <form action="{{ route('place.order') }}" method="POST" id="checkout-form" class="needs-validation" novalidate>
        @csrf
        
        <div class="row g-4">
            <!-- Left Column - Form -->
            <div class="col-lg-8">
                <!-- Progress Steps -->
                <div class="card mb-4" style="border: 1px solid #ddd; border-radius: 3px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-center">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; background-color: #333; color: white;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="mt-2 small" style="color: #333;">Your Details</div>
                            </div>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 2px;">
                                    <div class="progress-bar" style="width: 33%; background-color: #333;"></div>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="rounded-circle border d-inline-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; border-color: #ccc !important; color: #777;">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="mt-2 small" style="color: #777;">Delivery</div>
                            </div>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 2px;">
                                    <div class="progress-bar" style="width: 0%; background-color: #ddd;"></div>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="rounded-circle border d-inline-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; border-color: #ccc !important; color: #777;">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="mt-2 small" style="color: #777;">Payment</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Billing Information -->
                <div class="card mb-4" style="border: 1px solid #ddd; border-radius: 3px;">
                    <div class="card-header bg-white border-0 pb-0 pt-3" style="border-bottom: 1px solid #eee;">
                        <h5 class="mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                            <i class="fas fa-user-circle me-2" style="color: #333;"></i>
                            Billing Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label" style="color: #333;">First Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('first_name') is-invalid @enderror" 
                                       id="first_name" 
                                       name="first_name"
                                       value="{{ old('first_name', $userData['first_name'] ?? '') }}"
                                       required
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <div class="invalid-feedback">
                                    Please enter your first name.
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="last_name" class="form-label" style="color: #333;">Last Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('last_name') is-invalid @enderror" 
                                       id="last_name" 
                                       name="last_name"
                                       value="{{ old('last_name', $userData['last_name'] ?? '') }}"
                                       required
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <div class="invalid-feedback">
                                    Please enter your last name.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label for="email" class="form-label" style="color: #333;">Email Address <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email"
                                       value="{{ old('email', $userData['email'] ?? '') }}"
                                       required
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label for="phone" class="form-label" style="color: #333;">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text" style="background-color: #f8f9fa; border: 1px solid #ccc; border-right: none; color: #777;">
                                        <i class="fas fa-phone"></i>
                                    </span>
                                    <input type="tel" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone"
                                           value="{{ old('phone', $userData['phone'] ?? '') }}"
                                           placeholder="07123 456789"
                                           required
                                           style="border: 1px solid #ccc; border-left: none; border-radius: 0 2px 2px 0;">
                                    <div class="invalid-feedback">
                                        Please enter a valid UK phone number.
                                    </div>
                                </div>
                                <small class="form-text" style="color: #777;">UK format: 07123 456789</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Address -->
                <div class="card mb-4" style="border: 1px solid #ddd; border-radius: 3px;">
                    <div class="card-header bg-white border-0 pb-0 pt-3" style="border-bottom: 1px solid #eee;">
                        <h5 class="mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                            <i class="fas fa-home me-2" style="color: #333;"></i>
                            Shipping Address
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address_line1" class="form-label" style="color: #333;">Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('address_line1') is-invalid @enderror" 
                                       id="address_line1" 
                                       name="address_line1"
                                       value="{{ old('address_line1', $userData['address_line1'] ?? '') }}"
                                       placeholder="123 Main Street"
                                       required
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <div class="invalid-feedback">
                                    Please enter your address.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label for="address_line2" class="form-label" style="color: #555;">Address Line 2 (Optional)</label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="address_line2" 
                                       name="address_line2"
                                       value="{{ old('address_line2', $userData['address_line2'] ?? '') }}"
                                       placeholder="Apartment, studio, or floor"
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="city" class="form-label" style="color: #333;">Town/City <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('city') is-invalid @enderror" 
                                       id="city" 
                                       name="city"
                                       value="{{ old('city', $userData['city'] ?? 'London') }}"
                                       required
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <div class="invalid-feedback">
                                    Please enter your city.
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="county" class="form-label" style="color: #555;">County (Optional)</label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="county" 
                                       name="county"
                                       value="{{ old('county', $userData['county'] ?? '') }}"
                                       placeholder="Greater London"
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="postcode" class="form-label" style="color: #333;">Postcode <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text" style="background-color: #f8f9fa; border: 1px solid #ccc; border-right: none; color: #777;">
                                        <i class="fas fa-mail-bulk"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('postcode') is-invalid @enderror" 
                                           id="postcode" 
                                           name="postal_code"
                                           value="{{ old('postcode', $userData['postcode'] ?? '') }}"
                                           placeholder="SW1A 1AA"
                                           required
                                           style="border: 1px solid #ccc; border-left: none; border-radius: 0 2px 2px 0;">
                                    <div class="invalid-feedback">
                                        Please enter a valid UK postcode.
                                    </div>
                                </div>
                                <small class="form-text" style="color: #777;">UK format: AB12 3CD</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="country" class="form-label" style="color: #333;">Country <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg @error('country') is-invalid @enderror" 
                                        id="country" 
                                        name="country"
                                        required
                                        style="border: 1px solid #ccc; border-radius: 2px; color: #333;">
                                    <option value="United Kingdom" selected>United Kingdom</option>
                                    <option value="England">England</option>
                                    <option value="Scotland">Scotland</option>
                                    <option value="Wales">Wales</option>
                                    <option value="Northern Ireland">Northern Ireland</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select your country.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Delivery & Payment -->
                <div class="card mb-4" style="border: 1px solid #ddd; border-radius: 3px;">
                    <div class="card-header bg-white border-0 pb-0 pt-3" style="border-bottom: 1px solid #eee;">
                        <h5 class="mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                            <i class="fas fa-shipping-fast me-2" style="color: #333;"></i>
                            Delivery & Payment
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Delivery Method -->
                            <div class="col-12">
                                <label class="form-label" style="color: #333;">Delivery Method <span class="text-danger">*</span></label>
                                <div class="border rounded p-3" style="border: 1px solid #ddd !important;">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="delivery_method" id="standard" value="standard" checked required
                                               style="border: 1px solid #888;">
                                        <label class="form-check-label d-flex justify-content-between" for="standard" style="color: #333;">
                                            <div>
                                                <strong>Standard Delivery</strong>
                                                <div style="color: #777; font-size: 0.875em;">48hrs - Up to 3 working days</div>
                                            </div>
                                            @if($subtotal >= 39.99)
                                                <span class="fw-bold text-success">FREE</span>
                                            @else
                                                <span class="fw-bold">£{{ number_format($standardShipping, 2) }}</span>
                                            @endif
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="delivery_method" id="next_day" value="next_day"
                                               style="border: 1px solid #888;">
                                        <label class="form-check-label d-flex justify-content-between" for="next_day" style="color: #333;">
                                            <div>
                                                <strong>Next Day Delivery</strong>
                                                <div style="color: #777; font-size: 0.875em;">24hrs - Order by 4pm for next day</div>
                                            </div>
                                            @if($subtotal >= 75)
                                                <span class="fw-bold text-success">FREE</span>
                                            @else
                                                <span class="fw-bold">£{{ number_format($nextDayShipping, 2) }}</span>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Shipping Information Notice -->
                                <div class="alert alert-info mt-3 mb-0 p-3" style="background-color: #f0f8ff; border: 1px solid #b6d4fe; color: #055160;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Shipping Information:</strong>
                                    <ul class="mb-0 mt-2" style="padding-left: 20px;">
                                        <li>Standard: FREE over £39.99, otherwise £3.99</li>
                                        <li>Next Day: FREE over £75, otherwise £6.99</li>
                                        <li>UK mainland only. Weekends & bank holidays excluded</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="col-12">
                                <label class="form-label" style="color: #333;">Payment Method <span class="text-danger">*</span></label>
                                <div class="border rounded p-3" style="border: 1px solid #ddd !important;">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked required
                                               style="border: 1px solid #888;">
                                        <label class="form-check-label" for="card" style="color: #333;">
                                            <i class="fab fa-cc-visa fa-lg me-2" style="color: #1a1f71;"></i>
                                            <i class="fab fa-cc-mastercard fa-lg me-2" style="color: #eb001b;"></i>
                                            <i class="fab fa-cc-amex fa-lg me-2" style="color: #006fcf;"></i>
                                            Credit/Debit Card
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal"
                                               style="border: 1px solid #888;">
                                        <label class="form-check-label" for="paypal" style="color: #333;">
                                            <i class="fab fa-paypal fa-lg me-2" style="color: #003087;"></i>
                                            PayPal
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card Details -->
                            <div class="col-12" id="card-details">
                                <div class="border rounded p-4" style="border: 1px solid #ddd; background-color: #f9f9f9;">
                                    <h6 class="mb-3" style="color: #333;">Card Details</h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="card_number" class="form-label" style="color: #333;">Card Number <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" 
                                                       class="form-control @error('card_number') is-invalid @enderror" 
                                                       id="card_number" 
                                                       name="card_number"
                                                       placeholder="4242 4242 4242 4242"
                                                       maxlength="19"
                                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                                <span class="input-group-text" id="card-type-icon" style="background: #fff; border: 1px solid #ccc; border-left: none; min-width: 50px;">
                                                    <i class="far fa-credit-card" style="color: #999;"></i>
                                                </span>
                                            </div>
                                            <div id="card-error" class="text-danger small mt-1" style="display: none;"></div>
                                            <div id="card-success" class="text-success small mt-1" style="display: none;">
                                                <i class="fas fa-check-circle"></i> Valid card number
                                            </div>
                                            <small class="form-text" style="color: #777;">Enter your card number (13-16 digits)</small>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="card_expiry" class="form-label" style="color: #333;">Expiry Date <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('card_expiry') is-invalid @enderror" 
                                                   id="card_expiry" 
                                                   name="card_expiry"
                                                   placeholder="MM/YY"
                                                   maxlength="5"
                                                   style="border: 1px solid #ccc; border-radius: 2px;">
                                            <div id="expiry-error" class="text-danger small mt-1" style="display: none;"></div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="card_cvc" class="form-label" style="color: #333;">CVV <span class="text-danger">*</span></label>
                                            <input type="password" 
                                                   class="form-control @error('card_cvc') is-invalid @enderror" 
                                                   id="card_cvc" 
                                                   name="card_cvc"
                                                   placeholder="123"
                                                   maxlength="4"
                                                   style="border: 1px solid #ccc; border-radius: 2px;">
                                            <div id="cvv-error" class="text-danger small mt-1" style="display: none;"></div>
                                            <small class="form-text" style="color: #777;">3-4 digits on back of card</small>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="card_name" class="form-label" style="color: #333;">Name on Card <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('card_name') is-invalid @enderror" 
                                                   id="card_name" 
                                                   name="card_name"
                                                   placeholder="JOHN DOE"
                                                   style="border: 1px solid #ccc; border-radius: 2px;">
                                            <div id="name-error" class="text-danger small mt-1" style="display: none;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Notes -->
                            <div class="col-12">
                                <label for="notes" class="form-label" style="color: #333;">Order Notes (Optional)</label>
                                <textarea class="form-control" 
                                          id="notes" 
                                          name="notes" 
                                          rows="3" 
                                          placeholder="Special instructions for delivery..."
                                          style="border: 1px solid #ccc; border-radius: 2px;">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Order Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px; border: 1px solid #ddd; border-radius: 3px;">
                    <div class="card-header bg-white border-0 pt-3" style="border-bottom: 1px solid #eee;">
                        <h5 class="mb-0" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                            <i class="fas fa-receipt me-2" style="color: #333;"></i>
                            Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Cart Items with Images -->
                        <div class="mb-3">
                            <h6 class="mb-3" style="color: #333;">Items ({{ count($cart) }})</h6>
                            @foreach($cart as $id => $item)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom" style="border-bottom: 1px solid #eee !important;">
                                @if(isset($item['image']))
                                <img src="{{ asset('storage/' . $item['image']) }}" 
                                     class="rounded me-3" 
                                     width="60" 
                                     height="60" 
                                     style="object-fit: cover; border: 1px solid #eee; flex-shrink: 0;"
                                     alt="{{ $item['name'] }}">
                                @else
                                <div class="rounded me-3 d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px; background: #f8f9fa; border: 1px solid #eee; flex-shrink: 0;">
                                    <i class="fas fa-image" style="color: #ccc;"></i>
                                </div>
                                @endif
                                
                                <div class="flex-grow-1">
                                    <div style="font-weight: 500; color: #333; font-size: 14px;">{{ $item['name'] }}</div>
                                    <div style="font-size: 0.875em; color: #777;">
                                        Qty: {{ $item['quantity'] }}
                                        @if(isset($item['color']))
                                        • Color: {{ $item['color'] }}
                                        @endif
                                        @if(isset($item['size']))
                                        • Size: {{ $item['size'] }}
                                        @endif
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div style="font-weight: 500; color: #333;">£{{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                    <div style="font-size: 0.875em; color: #777;">£{{ number_format($item['price'], 2) }} each</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Order Totals -->
                        <div class="border-top pt-3" style="border-top: 1px solid #eee !important;">
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #555;">Subtotal</span>
                                <span style="color: #333;">£{{ number_format($subtotal, 2) }}</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #555;">Shipping</span>
                                <span id="shipping-display" style="color: #333;">
                                    @if($subtotal >= 39.99)
                                        <span class="text-success">FREE</span>
                                    @else
                                        £{{ number_format($standardShipping, 2) }}
                                    @endif
                                </span>
                            </div>
                            
                            @if($discount > 0)
                            <div class="d-flex justify-content-between mb-2" style="color: #27ae60;">
                                <span>
                                    <i class="fas fa-tag me-1"></i>
                                    Discount (WELCOME10)
                                </span>
                                <span>-£{{ number_format($discount, 2) }}</span>
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between mt-3 pt-3 border-top fw-bold fs-5" style="border-top: 2px solid #333 !important;">
                                <span style="color: #222;">Total</span>
                                <span id="total-display" style="color: #222;">
                                    @if($subtotal >= 39.99)
                                        £{{ number_format($subtotal - $discount, 2) }}
                                    @else
                                        £{{ number_format($subtotal + $standardShipping - $discount, 2) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <!-- Free Shipping Progress -->
                        @if($subtotal < 39.99)
                        <div class="mt-4">
                            <div class="alert alert-warning p-3" style="background-color: #fff3cd; border: 1px solid #ffc107; color: #856404;">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shipping-fast me-3" style="color: #856404;"></i>
                                    <div>
                                        <strong>Add £{{ number_format(39.99 - $subtotal, 2) }} more</strong> for FREE Standard Shipping!
                                        <div class="progress mt-2" style="height: 6px;">
                                            @php
                                                $progress = min(100, ($subtotal / 39.99) * 100);
                                            @endphp
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $progress }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Promo Code -->
                        <div class="mt-4">
                            <div class="input-group mb-3">
                                <input type="text" 
                                       class="form-control" 
                                       id="promo_code" 
                                       placeholder="Promo code"
                                       style="border: 1px solid #ccc; border-radius: 2px;">
                                <button class="btn" type="button" id="apply-promo"
                                        style="background: #555; color: white; border: 1px solid #555; border-radius: 2px;">
                                    Apply
                                </button>
                            </div>
                        </div>
                        
                        <!-- Terms & Submit -->
                        <div class="mt-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="terms" required
                                       style="border: 1px solid #888;">
                                <label class="form-check-label small" for="terms" style="color: #555;">
                                    I agree to the <a href="{{ route('terms') }}" class="text-decoration-none" style="color: #333;">Terms & Conditions</a> and <a href="{{ route('privacy') }}" class="text-decoration-none" style="color: #333;">Privacy Policy</a>
                                </label>
                                <div class="invalid-feedback">
                                    You must agree before submitting.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-lg w-100 py-3 fw-bold"
                                    style="background: #333; color: white; border: 1px solid #333; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                                <i class="fas fa-lock me-2"></i>
                                PLACE ORDER
                                <br>
                                <small id="order-total">£{{ number_format($grandTotal, 2) }}</small>
                            </button>
                            
                            <div class="text-center mt-3">
                                <a href="{{ route('cart') }}" class="text-decoration-none" style="color: #555;">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Back to Cart
                                </a>
                            </div>
                            
                            <div class="text-center mt-3 small" style="color: #777;">
                                <i class="fas fa-shield-alt me-1"></i>
                                Secure SSL Encryption
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @else
    <!-- Empty Cart -->
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-4x" style="color: #777;"></i>
        </div>
        <h3 class="mb-3" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">Your cart is empty</h3>
        <p class="mb-4" style="color: #777;">Add some items to your cart first!</p>
        <a href="{{ route('shop') }}" class="btn btn-lg" style="background: #333; color: white; border: 1px solid #333; border-radius: 2px; padding: 10px 30px;">
            <i class="fas fa-store me-2"></i>
            Continue Shopping
        </a>
    </div>
    @endif
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Checkout page loaded');
    
    // =============================================
    // CARD NUMBER VALIDATION - WORKS FOR ANY VALID CARD
    // =============================================
    const cardNumber = document.getElementById('card_number');
    const cardError = document.getElementById('card-error');
    const cardSuccess = document.getElementById('card-success');
    const cardTypeIcon = document.getElementById('card-type-icon');
    
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            // Remove all non-digits
            let value = this.value.replace(/\D/g, '');
            
            // Format with spaces every 4 digits
            let formatted = '';
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formatted += ' ';
                }
                formatted += value[i];
            }
            this.value = formatted.substring(0, 19);
            
            // Validate the card number
            validateCardNumber(value);
        });
        
        function validateCardNumber(number) {
            const cleanNumber = number.replace(/\s/g, '');
            
            // Hide previous messages
            cardError.style.display = 'none';
            cardSuccess.style.display = 'none';
            cardNumber.classList.remove('is-valid', 'is-invalid');
            
            // If empty, show default icon
            if (cleanNumber.length === 0) {
                cardTypeIcon.innerHTML = '<i class="far fa-credit-card" style="color: #999;"></i>';
                return;
            }
            
            // Check minimum length (at least 13 digits for valid cards)
            if (cleanNumber.length < 13) {
                cardError.textContent = 'Card number must be at least 13 digits.';
                cardError.style.display = 'block';
                cardTypeIcon.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #dc3545;"></i>';
                cardNumber.classList.add('is-invalid');
                return;
            }
            
            // Check maximum length (most cards are 16 digits, Amex is 15)
            if (cleanNumber.length > 16) {
                cardError.textContent = 'Card number cannot exceed 16 digits.';
                cardError.style.display = 'block';
                cardTypeIcon.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #dc3545;"></i>';
                cardNumber.classList.add('is-invalid');
                return;
            }
            
            // =============================================
            // THE LUHN ALGORITHM - WORKS FOR ALL CARDS
            // =============================================
            let sum = 0;
            let alternate = false;
            
            for (let i = cleanNumber.length - 1; i >= 0; i--) {
                let n = parseInt(cleanNumber.charAt(i), 10);
                if (alternate) {
                    n *= 2;
                    if (n > 9) {
                        n = (n % 10) + 1;
                    }
                }
                sum += n;
                alternate = !alternate;
            }
            
            const isValid = (sum % 10 === 0);
            
            if (isValid) {
                // Card is VALID - Show success with card type
                const cardType = getCardType(cleanNumber);
                const cardColors = {
                    'visa': '#1a1f71',
                    'mastercard': '#eb001b',
                    'amex': '#006fcf',
                    'discover': '#ff6000',
                    'diners': '#0076be',
                    'jcb': '#003087',
                    'maestro': '#0099cc'
                };
                
                let iconClass = 'far fa-credit-card';
                let color = '#28a745';
                let typeName = 'Card';
                
                switch(cardType) {
                    case 'visa':
                        iconClass = 'fab fa-cc-visa';
                        color = cardColors.visa;
                        typeName = 'Visa';
                        break;
                    case 'mastercard':
                        iconClass = 'fab fa-cc-mastercard';
                        color = cardColors.mastercard;
                        typeName = 'Mastercard';
                        break;
                    case 'amex':
                        iconClass = 'fab fa-cc-amex';
                        color = cardColors.amex;
                        typeName = 'American Express';
                        break;
                    case 'discover':
                        iconClass = 'fab fa-cc-discover';
                        color = cardColors.discover;
                        typeName = 'Discover';
                        break;
                    case 'diners':
                        iconClass = 'fab fa-cc-diners-club';
                        color = cardColors.diners;
                        typeName = 'Diners Club';
                        break;
                    case 'jcb':
                        iconClass = 'fab fa-cc-jcb';
                        color = cardColors.jcb;
                        typeName = 'JCB';
                        break;
                    case 'maestro':
                        iconClass = 'fab fa-cc-mastercard';
                        color = cardColors.maestro;
                        typeName = 'Maestro';
                        break;
                    default:
                        iconClass = 'far fa-credit-card';
                        color = '#28a745';
                        typeName = 'Card';
                }
                
                cardTypeIcon.innerHTML = `<i class="${iconClass}" style="color: ${color}; font-size: 24px;"></i>`;
                cardSuccess.innerHTML = `<i class="fas fa-check-circle"></i> Valid ${typeName} number`;
                cardSuccess.style.display = 'block';
                cardNumber.classList.add('is-valid');
                
            } else {
                // Card is INVALID
                cardError.textContent = 'Invalid card number. Please check and try again.';
                cardError.style.display = 'block';
                cardTypeIcon.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #dc3545;"></i>';
                cardNumber.classList.add('is-invalid');
            }
        }
        
        function getCardType(number) {
            const patterns = {
                'amex': /^3[47]/,
                'visa': /^4/,
                'mastercard': /^(5[1-5]|2[2-7])/,
                'discover': /^6(?:011|5)/,
                'diners': /^3(?:0[0-5]|[68])/,
                'jcb': /^35/,
                'maestro': /^(50|5[6-8]|6)/
            };
            
            for (const [type, pattern] of Object.entries(patterns)) {
                if (pattern.test(number)) {
                    return type;
                }
            }
            return 'unknown';
        }
    }
    
    // =============================================
    // EXPIRY DATE VALIDATION
    // =============================================
    const cardExpiry = document.getElementById('card_expiry');
    const expiryError = document.getElementById('expiry-error');
    
    if (cardExpiry) {
        cardExpiry.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value.substring(0, 5);
            
            // Validate expiry
            expiryError.style.display = 'none';
            cardExpiry.classList.remove('is-valid', 'is-invalid');
            
            if (e.target.value.length === 5) {
                const parts = e.target.value.split('/');
                const month = parseInt(parts[0]);
                const year = parseInt(parts[1]);
                
                if (isNaN(month) || isNaN(year) || month < 1 || month > 12) {
                    expiryError.textContent = 'Invalid month (01-12)';
                    expiryError.style.display = 'block';
                    cardExpiry.classList.add('is-invalid');
                } else {
                    // Check if card is expired
                    const now = new Date();
                    const currentYear = now.getFullYear() % 100;
                    const currentMonth = now.getMonth() + 1;
                    
                    if (year < currentYear || (year === currentYear && month < currentMonth)) {
                        expiryError.textContent = 'Card has expired';
                        expiryError.style.display = 'block';
                        cardExpiry.classList.add('is-invalid');
                    } else {
                        cardExpiry.classList.add('is-valid');
                    }
                }
            }
        });
    }
    
    // =============================================
    // CVV VALIDATION
    // =============================================
    const cardCvc = document.getElementById('card_cvc');
    const cvvError = document.getElementById('cvv-error');
    
    if (cardCvc) {
        cardCvc.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value.substring(0, 4);
            
            cvvError.style.display = 'none';
            cardCvc.classList.remove('is-valid', 'is-invalid');
            
            if (value.length > 0) {
                if (value.length < 3 || value.length > 4) {
                    cvvError.textContent = 'CVV must be 3 or 4 digits';
                    cvvError.style.display = 'block';
                    cardCvc.classList.add('is-invalid');
                } else {
                    cardCvc.classList.add('is-valid');
                }
            }
        });
    }
    
    // =============================================
    // NAME ON CARD VALIDATION
    // =============================================
    const cardName = document.getElementById('card_name');
    const nameError = document.getElementById('name-error');
    
    if (cardName) {
        cardName.addEventListener('input', function(e) {
            nameError.style.display = 'none';
            cardName.classList.remove('is-valid', 'is-invalid');
            
            if (e.target.value.length > 0) {
                if (e.target.value.length < 2) {
                    nameError.textContent = 'Please enter the full name on card';
                    nameError.style.display = 'block';
                    cardName.classList.add('is-invalid');
                } else {
                    cardName.classList.add('is-valid');
                }
            }
        });
    }
    
    // =============================================
    // FORM VALIDATION ON SUBMIT
    // =============================================
    const form = document.getElementById('checkout-form');
    
    form.addEventListener('submit', function(e) {
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
        
        if (selectedPayment && selectedPayment.value === 'card') {
            // Validate card number
            const cardNumber = document.getElementById('card_number');
            const cleanNumber = cardNumber.value.replace(/\s/g, '');
            
            // Luhn check
            let sum = 0;
            let alternate = false;
            for (let i = cleanNumber.length - 1; i >= 0; i--) {
                let n = parseInt(cleanNumber.charAt(i), 10);
                if (alternate) {
                    n *= 2;
                    if (n > 9) {
                        n = (n % 10) + 1;
                    }
                }
                sum += n;
                alternate = !alternate;
            }
            const isValid = (sum % 10 === 0);
            
            if (!isValid || cleanNumber.length < 13) {
                e.preventDefault();
                alert('Please enter a valid card number');
                cardNumber.focus();
                return false;
            }
            
            // Validate expiry
            const expiry = document.getElementById('card_expiry');
            if (expiry.value.length !== 5) {
                e.preventDefault();
                alert('Please enter a valid expiry date (MM/YY)');
                expiry.focus();
                return false;
            }
            
            // Validate CVV
            const cvc = document.getElementById('card_cvc');
            if (cvc.value.length < 3) {
                e.preventDefault();
                alert('Please enter a valid CVV (3-4 digits)');
                cvc.focus();
                return false;
            }
            
            // Validate name
            const name = document.getElementById('card_name');
            if (name.value.length < 2) {
                e.preventDefault();
                alert('Please enter the name on card');
                name.focus();
                return false;
            }
        }
        
        // Check terms
        const terms = document.getElementById('terms');
        if (!terms.checked) {
            e.preventDefault();
            alert('Please agree to the Terms & Conditions');
            terms.focus();
            return false;
        }
    });
    
    // =============================================
    // APPLY PROMO CODE
    // =============================================
    const applyPromo = document.getElementById('apply-promo');
    const promoCode = document.getElementById('promo_code');
    
    if (applyPromo && promoCode) {
        applyPromo.addEventListener('click', function() {
            if (promoCode.value === 'WELCOME10') {
                alert('10% discount applied!');
                location.reload();
            } else if (promoCode.value) {
                alert('Invalid promo code');
            } else {
                alert('Please enter a promo code');
            }
        });
    }
    
    // =============================================
    // DELIVERY METHOD CHANGE
    // =============================================
    const deliveryMethod = document.querySelectorAll('input[name="delivery_method"]');
    const shippingDisplay = document.getElementById('shipping-display');
    const totalDisplay = document.getElementById('total-display');
    const orderTotal = document.getElementById('order-total');
    
    deliveryMethod.forEach(radio => {
        radio.addEventListener('change', function() {
            let shipping = 0;
            let subtotal = {{ $subtotal }};
            let discount = {{ $discount }};
            
            if (this.value === 'standard') {
                shipping = {{ $subtotal >= 39.99 ? 0 : 3.99 }};
                shippingDisplay.innerHTML = shipping === 0 ? 
                    '<span class="text-success">FREE</span>' : 
                    '£' + shipping.toFixed(2);
            } else if (this.value === 'next_day') {
                shipping = {{ $subtotal >= 75 ? 0 : 6.99 }};
                shippingDisplay.innerHTML = shipping === 0 ? 
                    '<span class="text-success">FREE</span>' : 
                    '£' + shipping.toFixed(2);
            }
            
            let total = subtotal + shipping - discount;
            totalDisplay.textContent = '£' + total.toFixed(2);
            
            if (orderTotal) {
                orderTotal.textContent = '£' + total.toFixed(2);
            }
        });
    });
    
    // =============================================
    // PHONE NUMBER FORMAT
    // =============================================
    const phone = document.getElementById('phone');
    if (phone) {
        phone.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.startsWith('0') && value.length <= 5) {
                    value = value.substring(0, 5) + ' ' + value.substring(5);
                } else if (value.length > 5) {
                    value = value.substring(0, 5) + ' ' + value.substring(5, 11);
                }
            }
            e.target.value = value;
        });
    }
    
    // =============================================
    // POSTCODE FORMAT
    // =============================================
    const postcode = document.getElementById('postcode');
    if (postcode) {
        postcode.addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase().replace(/\s/g, '');
            if (value.length > 3) {
                value = value.substring(0, value.length - 3) + ' ' + value.substring(value.length - 3);
            }
            e.target.value = value.substring(0, 8);
        });
    }
    
    console.log('Checkout page initialized successfully');
});
</script>

<style>
/* ============================================= */
/* ========== MOBILE RESPONSIVE STYLES ========== */
/* ============================================= */

.container {
    padding-left: 15px;
    padding-right: 15px;
}

@media (max-width: 768px) {
    .container {
        padding-left: 12px;
        padding-right: 12px;
    }
    
    .py-5 {
        padding-top: 20px !important;
        padding-bottom: 20px !important;
    }
    
    .card .d-flex.justify-content-between .text-center .mt-2 {
        font-size: 9px;
    }
    
    .card .d-flex.justify-content-between .rounded-circle {
        width: 30px !important;
        height: 30px !important;
    }
    
    .card .d-flex.justify-content-between .rounded-circle i {
        font-size: 12px;
    }
    
    .card .d-flex.justify-content-between .flex-grow-1 {
        display: none;
    }
    
    .form-label {
        font-size: 13px;
    }
    
    .form-control-lg {
        font-size: 14px;
        padding: 10px 12px;
    }
    
    .card-header h5 {
        font-size: 15px;
    }
}

@media (max-width: 576px) {
    .container {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .py-5 {
        padding-top: 15px !important;
        padding-bottom: 15px !important;
    }
    
    h2 {
        font-size: 20px;
    }
    
    .badge {
        font-size: 10px;
        padding: 4px 10px !important;
    }
    
    .col-md-6 {
        width: 100%;
    }
    
    .form-control-lg {
        font-size: 13px;
        padding: 8px 10px;
    }
    
    .input-group-lg .form-control,
    .input-group-lg .input-group-text {
        font-size: 13px;
        padding: 8px 10px;
    }
    
    .card-body {
        padding: 15px;
    }
    
    .card-header {
        padding: 10px 15px;
    }
    
    .sticky-top {
        position: static !important;
    }
    
    .btn-lg {
        font-size: 14px;
        padding: 12px !important;
    }
    
    .card .d-flex.justify-content-between .text-center .mt-2 {
        display: none;
    }
    
    .card .d-flex.justify-content-between .rounded-circle {
        width: 25px !important;
        height: 25px !important;
    }
    
    .card .d-flex.justify-content-between .rounded-circle i {
        font-size: 10px;
    }
}

@media (max-width: 400px) {
    .container {
        padding-left: 8px;
        padding-right: 8px;
    }
    
    h2 {
        font-size: 18px;
    }
    
    .form-control-lg {
        font-size: 12px;
        padding: 6px 8px;
    }
    
    .card-body {
        padding: 12px;
    }
    
    .card-header {
        padding: 8px 12px;
    }
    
    .card-header h5 {
        font-size: 13px;
    }
    
    .btn-lg {
        font-size: 13px;
        padding: 10px !important;
    }
}

/* ============================================= */
/* ========== BUTTON STYLES ========== */
/* ============================================= */
#apply-promo:hover {
    background-color: #444 !important;
    border-color: #444 !important;
}

button[type="submit"]:hover {
    background-color: #222 !important;
    border-color: #222 !important;
    transform: translateY(-2px);
}

.form-check-input:checked {
    background-color: #333;
    border-color: #333;
}

.form-check-input:hover {
    border-color: #333 !important;
}

/* ============================================= */
/* ========== CARD VALIDATION STYLES ========== */
/* ============================================= */
.is-invalid {
    border-color: #dc3545 !important;
}

.is-valid {
    border-color: #28a745 !important;
}

#card-type-icon {
    min-width: 50px;
    justify-content: center;
}

/* ============================================= */
/* ========== PROGRESS BAR ========== */
/* ============================================= */
.progress {
    background-color: #e9ecef;
    border-radius: 2px;
}

.progress-bar {
    transition: width 0.6s ease;
}

/* ============================================= */
/* ========== STICKY SIDEBAR ========== */
/* ============================================= */
@media (max-width: 991.98px) {
    .sticky-top {
        position: static !important;
    }
}

/* ============================================= */
/* ========== CARD DETAILS ANIMATION ========== */
/* ============================================= */
#card-details {
    transition: all 0.3s ease;
}
</style>
@endsection
@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Shipping & Delivery Information</h3>
                        <span class="bz-breadcrumb-content-subtitle">How we deliver your orders</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Shipping Details</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="shipping-details-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="shipping-content">
                    
                    <!-- Introduction - SIMPLE -->
                    <div class="intro-text mb-5">
                        <h2 class="mb-3">Shipping & Delivery Policy</h2>
                        <p>We strive to deliver your orders as quickly and efficiently as possible. Below you'll find all the details about our shipping methods, delivery times, and costs.</p>
                    </div>
                    
                    <!-- Delivery Options - SIMPLE CLASSIC DESIGN -->
                    <div class="delivery-options">
                        
                        <!-- Standard Delivery -->
                        <div class="delivery-card mb-5 p-4 border">
                            <div class="delivery-header mb-4">
                                <h1 class="mb-2">Standard Delivery</h1>
                                <div class="delivery-tagline mb-3">
                                    <h3 class="text-muted">48hrs</h3>
                                </div>
                            </div>
                            
                            <div class="delivery-pricing mb-4 p-3 bg-light">
                                <h4 class="mb-2">
                                    <strong>FREE</strong> – when you spend over £29.99, or <strong>£3.99</strong> for orders under £39.99
                                </h4>
                            </div>
                            
                            <div class="delivery-details">
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-3">
                                        ✓ Delivery is up to 3 working days (excluding weekends and bank holidays)
                                    </li>
                                    <li class="mb-3">
                                        ✓ Free delivery when you spend £39.99 applies for UK mainland only
                                    </li>
                                    <li class="mb-3">
                                        ✓ We're unable to deliver during a specific time slot, but if you are likely to be out we are happy to deliver to a work, family or friend's address
                                    </li>
                                </ul>
                                
                                <div class="note-box p-3 bg-light">
                                    <p class="mb-0">
                                        <em><strong>Note:</strong> Standard delivery in 48hrs. Free delivery on orders above £30 or £3.99 for orders under £30</em>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Next Day Delivery -->
                        <div class="delivery-card mb-5 p-4 border">
                            <div class="delivery-header mb-4">
                                <h1 class="mb-2">Next Day Delivery</h1>
                                <div class="delivery-tagline mb-3">
                                    <h3 class="text-muted">24hrs</h3>
                                </div>
                            </div>
                            
                            <div class="delivery-pricing mb-4 p-3 bg-light">
                                <h4 class="mb-2">
                                    <strong>FREE</strong> for orders over £75, <strong>£6.99</strong> for orders under £75
                                </h4>
                            </div>
                            
                            <div class="delivery-details">
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-3">
                                        ✓ Order by 4pm Monday to Friday for next day delivery (excluding weekends and bank holidays)
                                    </li>
                                    <li class="mb-3">
                                        ✓ Orders placed after 4pm will be delivered in 2 working days
                                    </li>
                                    <li class="mb-3">
                                        ✓ Weekend only
                                    </li>
                                    <li class="mb-3">
                                        ✓ UK mainland only
                                    </li>
                                </ul>
                                
                                <div class="note-box p-3 bg-light">
                                    <p class="mb-0">
                                        <em><strong>Note:</strong> Express delivery via 24hrs. Free above £75, £6.99 for orders under £75</em>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Additional Information - SIMPLE -->
                    <div class="additional-info mt-5 pt-5 border-top">
                        <h4 class="mb-4">Important Information</h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="info-card p-4 border">
                                    <h5 class="mb-3">Delivery Timeframes</h5>
                                    <ul>
                                        <li class="mb-2">Orders are processed within 24-48 hours</li>
                                        <li class="mb-2">Delivery times start from when your order is dispatched</li>
                                        <li class="mb-2">Weekends and bank holidays are not counted as working days</li>
                                        <li>Delays may occur during peak seasons or due to courier issues</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="info-card p-4 border">
                                    <h5 class="mb-3">Order Tracking</h5>
                                    <ul>
                                        <li class="mb-2">Tracking information will be sent via email once your order is dispatched</li>
                                        <li class="mb-2">You can track your order using our tracking system</li>
                                        <li class="mb-2">If you haven't received tracking information within 48 hours, please contact us</li>
                                        <li>Signature may be required for delivery</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="info-card p-4 border">
                                    <h5 class="mb-3">Delivery Charges</h5>
                                    <ul>
                                        <li class="mb-2">Delivery charges are clearly shown at checkout</li>
                                        <li class="mb-2">Free delivery thresholds apply to UK mainland only</li>
                                        <li class="mb-2">Multiple item orders qualify for free delivery if total meets threshold</li>
                                        <li>Delivery charges are non-refundable</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="info-card p-4 border">
                                    <h5 class="mb-3">Need Help?</h5>
                                    <ul>
                                        <li class="mb-2">For delivery inquiries, contact: <strong>homespiredltd@gmail.com</strong></li>
                                        <li class="mb-2">Customer service hours: Mon-Fri 9am-5pm</li>
                                        <li class="mb-2">Response time: Within 24 hours</li>
                                        <li>Check our FAQ section for common questions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Call to Action - NAVBAR YELLOW COLOR -->
                    <div class="cta-section mt-5 p-5 text-center" style="background-color: #daa520;">
                        <h3 class="mb-3 text-dark">Ready to Place Your Order?</h3>
                        <p class="mb-4 text-dark">Choose from our reliable delivery options at checkout.</p>
                        <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                            <a href="{{ route('shop') }}" class="btn btn-dark btn-lg">
                                Continue Shopping
                            </a>
                            <a href="mailto:homespiredltd@gmail.com" class="btn btn-outline-dark btn-lg">
                                Email Us
                            </a>
                        </div>
                        <div class="mt-4 pt-3 border-top" style="border-color: #000 !important;">
                            <p class="mb-2 text-dark">Have questions about delivery?</p>
                            <a href="mailto:homespiredltd@gmail.com" class="text-dark fw-bold">
                                homespiredltd@gmail.com
                            </a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* SIMPLE CLASSIC STYLES */
    .shipping-content {
        max-width: 1000px;
        margin: 0 auto;
        font-family: Arial, sans-serif;
    }
    
    /* SIMPLE CARD STYLES */
    .delivery-card {
        background: white;
        border: 1px solid #ddd !important;
    }
    
    /* SIMPLE HEADINGS */
    .delivery-header h1 {
        font-size: 28px;
        font-weight: bold;
        color: #000;
        margin-bottom: 5px;
    }
    
    .delivery-tagline h3 {
        font-size: 20px;
        color: #666;
        font-weight: normal;
    }
    
    /* SIMPLE PRICING */
    .delivery-pricing {
        background: #f9f9f9 !important;
        border: 1px solid #eee !important;
    }
    
    .delivery-pricing h4 {
        color: #333;
        font-size: 18px;
        font-weight: normal;
    }
    
    /* SIMPLE LIST */
    .delivery-details li {
        padding: 8px 0;
        font-size: 16px;
        color: #333;
    }
    
    /* SIMPLE NOTE BOX */
    .note-box {
        background-color: #f9f9f9 !important;
        border: 1px solid #ddd !important;
    }
    
    .note-box p {
        color: #555;
        font-size: 15px;
    }
    
    /* SIMPLE INFO CARDS */
    .info-card {
        border: 1px solid #ddd;
        background: #fff;
    }
    
    .info-card h5 {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        border-bottom: 2px solid #007bff;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    
    .info-card ul {
        padding-left: 20px;
        margin-bottom: 0;
    }
    
    .info-card li {
        margin-bottom: 8px;
        color: #444;
        font-size: 15px;
    }
    
    /* CTA SECTION - NAVBAR YELLOW COLOR (#daa520) */
    .cta-section {
        background: #daa520 !important; /* NAVBAR YELLOW COLOR */
        border: 1px solid #b8860b; /* Darker border like navbar */
    }
    
    .cta-section h3 {
        color: #000 !important; /* Black text on yellow */
        font-weight: bold;
    }
    
    .cta-section p {
        color: #000 !important; /* Black text on yellow */
    }
    
    .cta-section .btn-dark {
        background: #000 !important;
        color: #fff !important;
        border: none;
        padding: 12px 30px;
        font-weight: 500;
    }
    
    .cta-section .btn-dark:hover {
        background: #333 !important;
        color: #fff !important;
    }
    
    .cta-section .btn-outline-dark {
        border: 2px solid #000 !important;
        color: #000 !important;
        background: transparent;
        padding: 12px 30px;
        font-weight: 500;
    }
    
    .cta-section .btn-outline-dark:hover {
        background: #000 !important;
        color: #fff !important;
        border-color: #000 !important;
    }
    
    .cta-section .border-top {
        border-color: #000 !important;
    }
    
    .cta-section a.text-dark:hover {
        color: #333 !important;
        text-decoration: underline;
    }
    
    /* ===== FIX: TICKS ONLY IN SHIPPING SECTION ===== */
    /* Add ticks ONLY to shipping page lists */
    .shipping-details-area .delivery-details li::before,
    .delivery-card .delivery-details li::before {
        content: "✓ " !important;
        color: #28a745 !important;
        font-weight: bold !important;
        margin-right: 8px !important;
    }
    
    /* Remove ticks from ALL other lists */
    li::before {
        content: none !important;
        display: none !important;
    }
    
    /* Specifically remove ticks from navbar */
    .bz-main-menu li::before,
    .bz-main-menu ul li::before,
    .bz-header-main li::before,
    #sticky-header li::before,
    .navbar li::before,
    .navbar-nav li::before,
    .dropdown-menu li::before {
        content: none !important;
        display: none !important;
    }
    
    /* Keep info cards simple (no ticks) */
    .info-card li::before {
        content: "• " !important;
        color: #007bff !important;
        margin-right: 8px !important;
    }
    
    /* Remove all animations and fancy effects */
    .delivery-card:hover {
        transform: none;
        box-shadow: none;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .delivery-header h1 {
            font-size: 24px;
        }
        
        .delivery-tagline h3 {
            font-size: 18px;
        }
        
        .delivery-pricing h4 {
            font-size: 16px;
        }
        
        .delivery-details li {
            font-size: 15px;
        }
        
        .cta-section {
            padding: 30px 20px !important;
        }
        
        .cta-section .btn {
            width: 100%;
            margin-bottom: 10px;
        }
        
        .info-card h5 {
            font-size: 17px;
        }
        
        .info-card li {
            font-size: 14px;
        }
    }
</style>

@endsection
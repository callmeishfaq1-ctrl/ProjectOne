@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Terms of Service</h3>
                        <span class="bz-breadcrumb-content-subtitle">Website Usage Terms</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Terms of Service</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="terms-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="terms-content">
                    
                    <div class="intro-text mb-5">
                        <h2 class="mb-3">Terms of Service</h2>
                        <p class="lead">Last Updated: {{ date('F d, Y') }}</p>
                        <p>By using our website, you agree to these simple terms.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">1. Using Our Website</h4>
                        <p>You must be at least 18 years old to make purchases. You agree to provide accurate information when ordering.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">2. Orders and Payments</h4>
                        <p>All prices are in GBP (£). We accept major payment methods. Orders are processed within 1-2 business days.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">3. Shipping</h4>
                        <p>We ship to UK mainland. Delivery times are estimates. You're responsible for providing correct shipping address.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">4. Returns</h4>
                        <p>Unused items in original packaging can be returned within 30 days of delivery. See our Returns Policy for details.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">5. Account Security</h4>
                        <p>You're responsible for keeping your account login details secure.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">6. Website Content</h4>
                        <p>All website content (text, images, logos) belongs to us and cannot be copied without permission.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">7. Limitation of Liability</h4>
                        <p>We're not liable for indirect damages. Our maximum liability is limited to the order value.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">8. Changes to Terms</h4>
                        <p>We may update these terms. Continued use means you accept the updated terms.</p>
                    </div>
                    
                    <div class="terms-section mb-4">
                        <h4 class="mb-3">9. Contact</h4>
                        <p>Questions? Email: homespiredltd@gmail.com</p>
                    </div>
                    
                    <div class="final-note mt-5 p-4 bg-light rounded">
                        <p class="mb-2"><strong>By using our website, you agree to these Terms of Service.</strong></p>
                        <p class="mb-0">Thank you for shopping with us!</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .terms-content {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .terms-section {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }
    
    .terms-section:last-child {
        border-bottom: none;
    }
    
    .terms-section h4 {
        color: #333;
        font-weight: 600;
    }
    
    .final-note {
        border-left: 4px solid #007bff;
    }
</style>

@endsection
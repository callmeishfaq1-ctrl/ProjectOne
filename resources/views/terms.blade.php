@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Terms of Service</h3>
                        <span class="bz-breadcrumb-content-subtitle">Website Terms & Conditions</span>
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
                    
                    <!-- Introduction -->
                    <div class="intro-text mb-5">
                        <h2 class="mb-3">Terms of Service</h2>
                        <p class="lead">Last Updated: {{ date('F d, Y') }}</p>
                        <p>These Terms of Service govern your use of our website and services. By accessing or using our website, you agree to be bound by these Terms.</p>
                    </div>
                    
                    <!-- 1. Agreement to Terms -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">1. Agreement to Terms</h3>
                        <p>By accessing or using our website, you confirm that you have read, understood, and agree to be bound by these Terms of Service. If you do not agree with any part of these terms, you must not use our website.</p>
                    </div>
                    
                    <!-- 2. Eligibility -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">2. Eligibility</h3>
                        <p>You must be at least 18 years old to use our website and make purchases. By using our website, you represent and warrant that:</p>
                        <ul>
                            <li>You are at least 18 years of age</li>
                            <li>You have the legal capacity to enter into a binding contract</li>
                            <li>All information you provide is true, accurate, and complete</li>
                            <li>You will use the website in accordance with these Terms</li>
                        </ul>
                    </div>
                    
                    <!-- 3. Account Registration -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">3. Account Registration</h3>
                        <p>To access certain features, you may need to create an account. When creating an account, you agree to:</p>
                        <ul>
                            <li>Provide accurate and complete information</li>
                            <li>Maintain the security of your password</li>
                            <li>Accept responsibility for all activities under your account</li>
                            <li>Notify us immediately of any unauthorized use</li>
                        </ul>
                        <p>We reserve the right to suspend or terminate accounts that violate these Terms.</p>
                    </div>
                    
                    <!-- 4. Products and Services -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">4. Products and Services</h3>
                        
                        <h5 class="mt-4 mb-3">4.1 Product Information</h5>
                        <p>We strive to ensure product information is accurate. However, we do not warrant that product descriptions, images, or other content are error-free. Product colors may vary slightly due to monitor settings.</p>
                        
                        <h5 class="mt-4 mb-3">4.2 Pricing</h5>
                        <ul>
                            <li>All prices are in British Pounds (£)</li>
                            <li>Prices are subject to change without notice</li>
                            <li>Shipping costs are calculated at checkout</li>
                            <li>We reserve the right to refuse or cancel orders</li>
                        </ul>
                        
                        <h5 class="mt-4 mb-3">4.3 Availability</h5>
                        <p>All products are subject to availability. If a product becomes unavailable after you place an order, we will notify you and provide options.</p>
                    </div>
                    
                    <!-- 5. Orders and Payment -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">5. Orders and Payment</h3>
                        
                        <h5 class="mt-4 mb-3">5.1 Order Process</h5>
                        <p>When you place an order:</p>
                        <ol>
                            <li>You make an offer to purchase products</li>
                            <li>We send an order confirmation email</li>
                            <li>We process payment and prepare for shipment</li>
                            <li>You receive a dispatch confirmation email</li>
                        </ol>
                        
                        <h5 class="mt-4 mb-3">5.2 Payment Methods</h5>
                        <p>We accept various payment methods including credit/debit cards and PayPal. All payments are processed securely.</p>
                        
                        <h5 class="mt-4 mb-3">5.3 Order Changes</h5>
                        <p>You may request order changes within 1 hour of placement. Once an order enters processing, changes may not be possible.</p>
                    </div>
                    
                    <!-- 6. Shipping and Delivery -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">6. Shipping and Delivery</h3>
                        <p>Shipping information is available on our <a href="{{ route('shipping') }}">Shipping Policy</a> page. Key points:</p>
                        <ul>
                            <li>We ship to UK mainland addresses</li>
                            <li>Delivery times are estimates</li>
                            <li>You are responsible for providing accurate shipping information</li>
                            <li>Risk of loss passes to you upon delivery</li>
                        </ul>
                    </div>
                    
                    <!-- 7. Returns and Refunds -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">7. Returns and Refunds</h3>
                        <p>Our returns policy is detailed on our <a href="{{ route('returns') }}">Returns Policy</a> page. In summary:</p>
                        <ul>
                            <li>30-day return period for unused items</li>
                            <li>Items must be in original condition and packaging</li>
                            <li>Refunds are processed within 14 working days</li>
                            <li>Return shipping costs may apply</li>
                        </ul>
                    </div>
                    
                    <!-- 8. Intellectual Property -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">8. Intellectual Property</h3>
                        <p>All content on our website, including:</p>
                        <ul>
                            <li>Text, graphics, logos, and images</li>
                            <li>Product descriptions and specifications</li>
                            <li>Trademarks and brand names</li>
                        </ul>
                        <p>is owned by or licensed to us and protected by intellectual property laws. You may not:</p>
                        <ul>
                            <li>Copy, reproduce, or distribute our content without permission</li>
                            <li>Use our trademarks without authorization</li>
                            <li>Create derivative works based on our content</li>
                        </ul>
                    </div>
                    
                    <!-- 9. User Conduct -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">9. User Conduct</h3>
                        <p>You agree not to:</p>
                        <ul>
                            <li>Use the website for any unlawful purpose</li>
                            <li>Submit false or misleading information</li>
                            <li>Interfere with website functionality</li>
                            <li>Attempt to gain unauthorized access</li>
                            <li>Harass, abuse, or harm other users</li>
                        </ul>
                    </div>
                    
                    <!-- 10. Limitation of Liability -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">10. Limitation of Liability</h3>
                        
                        <h5 class="mt-4 mb-3">10.1 Consumer Rights</h5>
                        <p>Nothing in these Terms affects your statutory consumer rights.</p>
                        
                        <h5 class="mt-4 mb-3">10.2 Our Liability</h5>
                        <p>To the extent permitted by law, we shall not be liable for:</p>
                        <ul>
                            <li>Indirect or consequential damages</li>
                            <li>Loss of profits or business opportunities</li>
                            <li>Errors in website content</li>
                            <li>Third-party actions</li>
                        </ul>
                        
                        <div class="note-box p-3 bg-light rounded mt-3">
                            <p class="mb-0">Our total liability for any claim shall not exceed the purchase price of the products in question.</p>
                        </div>
                    </div>
                    
                    <!-- 11. Indemnification -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">11. Indemnification</h3>
                        <p>You agree to indemnify us from any claims arising from:</p>
                        <ul>
                            <li>Your violation of these Terms</li>
                            <li>Your use of our website</li>
                            <li>Your violation of any laws</li>
                        </ul>
                    </div>
                    
                    <!-- 12. Termination -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">12. Termination</h3>
                        <p>We may terminate or suspend your access if you violate these Terms. Upon termination, your right to use the website ceases immediately.</p>
                    </div>
                    
                    <!-- 13. Governing Law -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">13. Governing Law</h3>
                        <p>These Terms shall be governed by the laws of England and Wales. Any disputes shall be subject to the jurisdiction of the courts of England and Wales.</p>
                    </div>
                    
                    <!-- 14. Changes to Terms -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">14. Changes to Terms</h3>
                        <p>We may update these Terms at any time. We will notify you of changes by updating the "Last Updated" date. Your continued use constitutes acceptance of updated Terms.</p>
                    </div>
                    
                    <!-- 15. Contact Information -->
                    <div class="terms-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">15. Contact Information</h3>
                        <p>For questions about these Terms:</p>
                        <div class="contact-box p-4 border rounded">
                            <p class="mb-1"><strong>Email:</strong> homespiredltd@gmail.com</p>
                            <p class="mb-0">We aim to respond within 2 business days</p>
                        </div>
                    </div>
                    
                    <!-- Final Notice -->
                    <div class="final-notice mt-5 p-4 bg-light rounded">
                        <h5 class="mb-3">Important Notice</h5>
                        <p class="mb-2">By using our website and services, you acknowledge that you have read, understood, and agree to these Terms of Service.</p>
                        <p class="mb-0">If you do not agree with any part of these Terms, please do not use our website.</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Terms of Service Styles */
    .terms-content {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .terms-section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    
    .terms-section h3 {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .terms-section h5 {
        color: #495057;
        font-weight: 600;
        margin-top: 20px;
    }
    
    .terms-section p, 
    .terms-section li {
        line-height: 1.7;
        color: #555;
    }
    
    .terms-section ul,
    .terms-section ol {
        padding-left: 20px;
        margin-bottom: 15px;
    }
    
    .terms-section li {
        margin-bottom: 8px;
    }
    
    .note-box {
        border-left: 4px solid #007bff;
    }
    
    .contact-box {
        background: #f8f9fa;
        max-width: 400px;
        border-left: 4px solid #28a745;
    }
    
    .final-notice {
        background: #f8f9fa;
        border-left: 4px solid #ffc107;
    }
    
    .breadcrumb-area {
        margin-bottom: 30px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .terms-section {
            padding: 20px;
        }
        
        .terms-section h3 {
            font-size: 1.3rem;
        }
        
        .terms-section h5 {
            font-size: 1.1rem;
        }
    }
</style>

@endsection
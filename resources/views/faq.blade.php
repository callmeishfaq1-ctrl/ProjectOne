@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Frequently Asked Questions</h3>
                        <span class="bz-breadcrumb-content-subtitle">Find answers to common questions</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>FAQ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="faq-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="faq-content">
                    
                    <!-- Introduction -->
                    <div class="intro-text mb-5 text-center">
                        <h2 class="mb-3">Frequently Asked Questions</h2>
                        <p class="lead mb-4">Can't find what you're looking for? Contact our customer support team.</p>
                        
                        <!-- Search Bar -->
                        <div class="search-faq mb-5">
                            <div class="input-group input-group-lg" style="max-width: 600px; margin: 0 auto;">
                                <input type="text" id="faqSearch" class="form-control" placeholder="Search for questions or topics...">
                                <button class="btn btn-dark" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Categories -->
                    <div class="faq-categories mb-5">
                        <h4 class="mb-4 text-center">Browse by Category</h4>
                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <a href="#ordering" class="category-card text-center p-4 border rounded d-block text-decoration-none">
                                    <i class="fas fa-shopping-cart fa-2x text-primary mb-3"></i>
                                    <h5>Ordering</h5>
                                    <p class="mb-0 text-muted small">Placing & Managing Orders</p>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="#shipping" class="category-card text-center p-4 border rounded d-block text-decoration-none">
                                    <i class="fas fa-truck fa-2x text-success mb-3"></i>
                                    <h5>Shipping & Delivery</h5>
                                    <p class="mb-0 text-muted small">Delivery Times & Costs</p>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="#returns" class="category-card text-center p-4 border rounded d-block text-decoration-none">
                                    <i class="fas fa-exchange-alt fa-2x text-warning mb-3"></i>
                                    <h5>Returns & Refunds</h5>
                                    <p class="mb-0 text-muted small">Return Policy & Process</p>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="#account" class="category-card text-center p-4 border rounded d-block text-decoration-none">
                                    <i class="fas fa-user fa-2x text-info mb-3"></i>
                                    <h5>Account & Payment</h5>
                                    <p class="mb-0 text-muted small">Payment & Account Issues</p>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ordering FAQs -->
                    <div class="faq-section mb-5" id="ordering">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-shopping-cart text-primary me-2"></i>
                            Ordering Questions
                        </h3>
                        
                        <div class="accordion" id="orderingAccordion">
                            <!-- Question 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ordering1">
                                        How do I place an order?
                                    </button>
                                </h2>
                                <div id="ordering1" class="accordion-collapse collapse show" data-bs-parent="#orderingAccordion">
                                    <div class="accordion-body">
                                        <p>To place an order:</p>
                                        <ol>
                                            <li>Browse our products and click "Add to Cart"</li>
                                            <li>Review your cart and click "Proceed to Checkout"</li>
                                            <li>Enter your shipping and billing information</li>
                                            <li>Choose your delivery method</li>
                                            <li>Review your order and complete payment</li>
                                            <li>You'll receive an order confirmation email</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ordering2">
                                        Can I modify or cancel my order?
                                    </button>
                                </h2>
                                <div id="ordering2" class="accordion-collapse collapse" data-bs-parent="#orderingAccordion">
                                    <div class="accordion-body">
                                        <p>You can modify or cancel your order within 1 hour of placing it. Please contact us immediately at <strong>homespiredltd@gmail.com</strong> with your order number. After 1 hour, the order enters processing and cannot be modified.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ordering3">
                                        How do I track my order?
                                    </button>
                                </h2>
                                <div id="ordering3" class="accordion-collapse collapse" data-bs-parent="#orderingAccordion">
                                    <div class="accordion-body">
                                        <p>Once your order is dispatched, you'll receive a tracking number via email. You can track your order using Royal Mail's tracking system. If you haven't received tracking information within 48 hours, please contact us.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ordering4">
                                        Do you accept bulk/wholesale orders?
                                    </button>
                                </h2>
                                <div id="ordering4" class="accordion-collapse collapse" data-bs-parent="#orderingAccordion">
                                    <div class="accordion-body">
                                        <p>Yes, we accept bulk and wholesale orders. Please contact us at <strong>homespiredltd@gmail.com</strong> with your requirements for custom pricing and delivery arrangements.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Shipping & Delivery FAQs -->
                    <div class="faq-section mb-5" id="shipping">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-truck text-success me-2"></i>
                            Shipping & Delivery
                        </h3>
                        
                        <div class="accordion" id="shippingAccordion">
                            <!-- Question 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#shipping1">
                                        What delivery options do you offer?
                                    </button>
                                </h2>
                                <div id="shipping1" class="accordion-collapse collapse show" data-bs-parent="#shippingAccordion">
                                    <div class="accordion-body">
                                        <p>We offer two delivery options:</p>
                                        <ul>
                                            <li><strong>Standard Delivery (Royal Mail 48hrs):</strong> 3-5 working days, FREE over £39.99 or £3.99</li>
                                            <li><strong>Next Day Delivery (Royal Mail 24hrs):</strong> Next working day, FREE over £75 or £5.99/£6.99</li>
                                        </ul>
                                        <p>For full details, visit our <a href="{{ route('shipping.details') }}">Shipping & Delivery</a> page.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping2">
                                        How long does delivery take?
                                    </button>
                                </h2>
                                <div id="shipping2" class="accordion-collapse collapse" data-bs-parent="#shippingAccordion">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><strong>Standard Delivery:</strong> 3-5 working days</li>
                                            <li><strong>Next Day Delivery:</strong> Next working day if ordered before 7pm</li>
                                            <li>Weekends and bank holidays are not counted as working days</li>
                                            <li>Delivery times start from dispatch, not order placement</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping3">
                                        Do you deliver outside the UK?
                                    </button>
                                </h2>
                                <div id="shipping3" class="accordion-collapse collapse" data-bs-parent="#shippingAccordion">
                                    <div class="accordion-body">
                                        <p>Currently, we only deliver to UK mainland addresses. This includes England, Scotland, and Wales. We do not deliver to:</p>
                                        <ul>
                                            <li>Northern Ireland</li>
                                            <li>Channel Islands</li>
                                            <li>Isle of Man</li>
                                            <li>BFPO addresses</li>
                                            <li>International addresses</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping4">
                                        What if I'm not home for delivery?
                                    </button>
                                </h2>
                                <div id="shipping4" class="accordion-collapse collapse" data-bs-parent="#shippingAccordion">
                                    <div class="accordion-body">
                                        <p>If you're not home, Royal Mail will:</p>
                                        <ol>
                                            <li>Attempt delivery to a neighbor</li>
                                            <li>Leave a "Something for You" card with collection instructions</li>
                                            <li>Hold the item at your local delivery office for 18 days</li>
                                        </ol>
                                        <p>You can also specify a delivery address where someone will be available (work, family, or friend's address).</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Returns & Refunds FAQs -->
                    <div class="faq-section mb-5" id="returns">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-exchange-alt text-warning me-2"></i>
                            Returns & Refunds
                        </h3>
                        
                        <div class="accordion" id="returnsAccordion">
                            <!-- Question 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#returns1">
                                        What is your return policy?
                                    </button>
                                </h2>
                                <div id="returns1" class="accordion-collapse collapse show" data-bs-parent="#returnsAccordion">
                                    <div class="accordion-body">
                                        <p>We offer a 30-day return policy from the date of delivery. Items must be:</p>
                                        <ul>
                                            <li>In original condition (unused, unopened)</li>
                                            <li>In original packaging with all tags/labels</li>
                                            <li>Accompanied by proof of purchase</li>
                                        </ul>
                                        <p>For hygiene reasons, certain items cannot be returned unless faulty.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#returns2">
                                        How do I return an item?
                                    </button>
                                </h2>
                                <div id="returns2" class="accordion-collapse collapse" data-bs-parent="#returnsAccordion">
                                    <div class="accordion-body">
                                        <p>To return an item:</p>
                                        <ol>
                                            <li>Contact us at <strong>homespiredltd@gmail.com</strong> for a Return Authorization Number</li>
                                            <li>Package the item securely in its original packaging</li>
                                            <li>Include the completed returns form (provided by us)</li>
                                            <li>Post using a tracked service (we recommend Royal Mail Signed For)</li>
                                            <li>Email us the tracking number</li>
                                        </ol>
                                        <p>Return shipping costs are the customer's responsibility unless the item is faulty.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#returns3">
                                        How long do refunds take?
                                    </button>
                                </h2>
                                <div id="returns3" class="accordion-collapse collapse" data-bs-parent="#returnsAccordion">
                                    <div class="accordion-body">
                                        <p>Once we receive your return:</p>
                                        <ul>
                                            <li>Inspection: 1-3 working days</li>
                                            <li>Refund processing: 3-5 working days</li>
                                            <li>Bank processing: 3-10 working days</li>
                                        </ul>
                                        <p>Total time: 7-18 working days from when we receive the return.</p>
                                        <p>Refunds are issued to the original payment method. Delivery charges are non-refundable unless the item is faulty.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#returns4">
                                        What if I receive a damaged or faulty item?
                                    </button>
                                </h2>
                                <div id="returns4" class="accordion-collapse collapse" data-bs-parent="#returnsAccordion">
                                    <div class="accordion-body">
                                        <p>If you receive a damaged or faulty item:</p>
                                        <ol>
                                            <li>Contact us within 48 hours of delivery at <strong>homespiredltd@gmail.com</strong></li>
                                            <li>Provide your order number and photos of the damage/fault</li>
                                            <li>We'll arrange a free return label</li>
                                            <li>Once received, we'll send a replacement or issue a full refund including shipping</li>
                                        </ol>
                                        <p>Please do not use damaged or faulty items as this may void your return rights.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account & Payment FAQs -->
                    <div class="faq-section mb-5" id="account">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-user text-info me-2"></i>
                            Account & Payment
                        </h3>
                        
                        <div class="accordion" id="accountAccordion">
                            <!-- Question 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#account1">
                                        What payment methods do you accept?
                                    </button>
                                </h2>
                                <div id="account1" class="accordion-collapse collapse show" data-bs-parent="#accountAccordion">
                                    <div class="accordion-body">
                                        <p>We accept the following payment methods:</p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <ul>
                                                    <li>Visa / Mastercard / American Express</li>
                                                    <li>Apple Pay</li>
                                                    <li>Google Pay</li>
                                                    <li>PayPal</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <ul>
                                                    <li>Shop Pay</li>
                                                    <li>Amazon Pay</li>
                                                    <li>Bank Transfer (for bulk orders)</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p>All payments are processed securely through encrypted connections.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#account2">
                                        Is my payment information secure?
                                    </button>
                                </h2>
                                <div id="account2" class="accordion-collapse collapse" data-bs-parent="#accountAccordion">
                                    <div class="accordion-body">
                                        <p>Yes, your payment information is completely secure:</p>
                                        <ul>
                                            <li>We use SSL encryption on all pages</li>
                                            <li>We never store your full card details</li>
                                            <li>Payments are processed through PCI-DSS compliant gateways</li>
                                            <li>We use 3D Secure authentication for added security</li>
                                            <li>All transactions are monitored for fraud</li>
                                        </ul>
                                        <p>You can shop with confidence knowing your information is protected.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#account3">
                                        Do I need to create an account to order?
                                    </button>
                                </h2>
                                <div id="account3" class="accordion-collapse collapse" data-bs-parent="#accountAccordion">
                                    <div class="accordion-body">
                                        <p>No, you can checkout as a guest. However, creating an account offers benefits:</p>
                                        <ul>
                                            <li>Faster checkout (saved address and payment details)</li>
                                            <li>Order history and tracking</li>
                                            <li>Easy returns management</li>
                                            <li>Wishlist functionality</li>
                                            <li>Exclusive offers and discounts</li>
                                        </ul>
                                        <p>You can create an account during checkout or at any time.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#account4">
                                        I forgot my password. How do I reset it?
                                    </button>
                                </h2>
                                <div id="account4" class="accordion-collapse collapse" data-bs-parent="#accountAccordion">
                                    <div class="accordion-body">
                                        <p>To reset your password:</p>
                                        <ol>
                                            <li>Go to the Login page</li>
                                            <li>Click "Forgot Password"</li>
                                            <li>Enter your email address</li>
                                            <li>Check your email for reset instructions</li>
                                            <li>Click the link and create a new password</li>
                                        </ol>
                                        <p>If you don't receive the email, check your spam folder or contact us at <strong>homespiredltd@gmail.com</strong>.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Still Have Questions -->
                    <div class="still-have-questions mt-5 pt-5 border-top">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="mb-3">Still have questions?</h4>
                                <p class="mb-0">Can't find the answer you're looking for? Our customer support team is here to help.</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <a href="mailto:homespiredltd@gmail.com" class="btn btn-dark btn-lg">
                                    <i class="fas fa-envelope me-2"></i> Contact Support
                                </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* FAQ Page Styles */
    .faq-content {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .category-card {
        transition: all 0.3s ease;
        background: white;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        border-color: #007bff !important;
    }
    
    .category-card h5 {
        color: #333;
        margin-bottom: 5px;
    }
    
    .faq-section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .accordion-button {
        font-weight: 600;
        padding: 20px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    
    .accordion-button:not(.collapsed) {
        background-color: #e7f1ff;
        color: #0c63e4;
        border-color: #86b7fe;
    }
    
    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .accordion-body {
        padding: 20px;
        background-color: white;
        border-left: 1px solid #dee2e6;
        border-right: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
    }
    
    .accordion-body ul, 
    .accordion-body ol {
        padding-left: 20px;
        margin-bottom: 15px;
    }
    
    .accordion-body li {
        margin-bottom: 8px;
    }
    
    .accordion-body strong {
        color: #2c3e50;
    }
    
    #faqSearch {
        border-color: #333;
        padding: 15px;
    }
    
    #faqSearch:focus {
        box-shadow: 0 0 0 0.25rem rgba(0,0,0,0.25);
        border-color: #000;
    }
    
    .search-faq .btn-dark {
        background: #000;
        border-color: #000;
        padding: 0 30px;
    }
    
    .search-faq .btn-dark:hover {
        background: #333;
        border-color: #333;
    }
    
    .still-have-questions {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
    }
    
    .still-have-questions .btn-dark {
        background: #000;
        border-color: #000;
        padding: 12px 30px;
    }
    
    .still-have-questions .btn-dark:hover {
        background: #333;
        border-color: #333;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .faq-section {
            padding: 20px;
        }
        
        .accordion-button {
            padding: 15px;
            font-size: 16px;
        }
        
        .accordion-body {
            padding: 15px;
        }
        
        .category-card {
            padding: 20px 15px !important;
        }
        
        .still-have-questions .col-md-4 {
            text-align: left !important;
            margin-top: 20px;
        }
        
        .still-have-questions .btn-lg {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Search Functionality
    const faqSearch = document.getElementById('faqSearch');
    if (faqSearch) {
        faqSearch.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const questions = document.querySelectorAll('.accordion-button');
            const answers = document.querySelectorAll('.accordion-collapse');
            
            questions.forEach((question, index) => {
                const questionText = question.textContent.toLowerCase();
                const answerText = question.nextElementSibling ? 
                                 question.nextElementSibling.textContent.toLowerCase() : '';
                
                if (questionText.includes(searchTerm) || answerText.includes(searchTerm)) {
                    question.parentElement.style.display = '';
                    // Open the accordion if it contains search term
                    if (searchTerm.length > 2 && answerText.includes(searchTerm)) {
                        const collapse = new bootstrap.Collapse(answers[index]);
                        collapse.show();
                    }
                } else {
                    question.parentElement.style.display = 'none';
                }
            });
        });
    }
    
    // Smooth scroll to categories
    const categoryLinks = document.querySelectorAll('.category-card');
    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
                
                // Highlight the section
                targetElement.style.backgroundColor = '#f8f9fa';
                setTimeout(() => {
                    targetElement.style.backgroundColor = '';
                }, 2000);
            }
        });
    });
    
    // Auto-open first accordion in each section
    const accordionButtons = document.querySelectorAll('.accordion-button');
    if (accordionButtons.length > 0) {
        // First one in each section is already open by default
        console.log('FAQ accordions initialized');
    }
});
</script>

@endsection
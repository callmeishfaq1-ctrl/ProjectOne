<footer>
    <div class="container">
        <div class="footer-content pt-60 pb-20">
            <div class="row gy-4">
                <!-- About Section -->
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="footer-widget mb-40">
                        <h3 class="footer-widget-title mb-25">About HomeSpired</h3>
                        <p class="footer-description mb-20">
                            HomeSpired brings you beautiful home, garden, and kids essentials in one place. Shop quality pieces, enjoy fast delivery, and make every room feel welcoming.
                        </p>
                        <div class="footer-contact-small">
                            <div><strong>Phone:</strong> <a href="tel:07495499035">07495499035</a></div>
                            <div><strong>Email:</strong> <a href="mailto:homespiredltd@gmail.com">homespiredltd@gmail.com</a></div>
                            <div><strong>Hours:</strong> Mon-Fri 9am - 5pm</div>
                        </div>
                    </div>
                </div>

                <!-- Shop Links -->
                <div class="col-xl-2 col-lg-2 col-md-6">
                    <div class="footer-widget mb-40">
                        <h3 class="footer-widget-title mb-25">Shop</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('shop') }}">All Products</a></li>
                            <li><a href="{{ route('category.gardening') }}">Gardening</a></li>
                            <li><a href="{{ route('category.household') }}">Household</a></li>
                            <li><a href="{{ route('category.kids') }}">Kids</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Customer Service -->
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="footer-widget mb-40">
                        <h3 class="footer-widget-title mb-25">Customer Service</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li><a href="{{ route('shipping.details') }}">Shipping & Delivery</a></li>
                            <li><a href="{{ route('faq') }}">FAQs</a></li>
                            <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Connect Section -->
                <div class="col-xl-3 col-lg-3 col-md-12">
                    <div class="footer-widget mb-40">
                        <h3 class="footer-widget-title mb-25">Connect</h3>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/share/1LWkZAi7VG/" target="_blank" class="social-icon facebook" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/homespired.uk" target="_blank" class="social-icon instagram" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                        <div class="payment-methods mt-4">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-amex"></i>
                            <i class="fab fa-cc-paypal"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom pt-30 border-top">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <p class="footer-copy mb-0">&copy; {{ date('Y') }} HomeSpired. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-bottom-links">
                        <a href="{{ route('terms') }}">Terms of Service</a>
                        <a href="{{ route('cookies') }}">Cookie Policy</a>
                        <a href="{{ route('privacy') }}">Privacy Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* ========== FOOTER BASE ========== */
    footer {
        background: #111111;
        color: #f5f5f5;
        padding: 40px 0 20px;
        margin: 0;
        width: 100%;
        overflow: hidden;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
        width: 100%;
    }

    .footer-widget {
        margin-bottom: 30px;
    }

    .footer-widget-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        color: #ffffff;
        padding-bottom: 12px;
    }

    .footer-widget-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 45px;
        height: 2px;
        background: #daa520;
    }

    .footer-description,
    .footer-contact-small div,
    .footer-copy,
    .footer-links li a,
    .footer-bottom-links a {
        color: rgba(255, 255, 255, 0.75);
    }

    .footer-description {
        line-height: 1.8;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .footer-contact-small div {
        margin-bottom: 10px;
        font-size: 14px;
    }

    .footer-contact-small a {
        color: #f5f5f5;
        text-decoration: none;
    }

    .footer-contact-small a:hover {
        color: #daa520;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links li a {
        color: rgba(255, 255, 255, 0.75);
        text-decoration: none;
        transition: color 0.3s ease;
        font-size: 14px;
    }

    .footer-links li a:hover {
        color: #daa520;
    }

    /* ========== SOCIAL ICONS ========== */
    .social-icons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 18px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .social-icon:hover {
        transform: translateY(-3px);
        background: #daa520;
        color: #111111;
        border-color: #daa520;
    }

    /* ========== PAYMENT METHODS ========== */
    .payment-methods {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .payment-methods i {
        font-size: 28px;
        color: rgba(255, 255, 255, 0.8);
        transition: color 0.3s ease;
    }

    .payment-methods i:hover {
        color: #daa520;
    }

    /* ========== FOOTER BOTTOM ========== */
    .footer-bottom {
        padding-top: 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .footer-copy {
        font-size: 13px;
        margin: 0;
        color: rgba(255, 255, 255, 0.65);
    }

    .footer-bottom-links {
        display: inline-flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .footer-bottom-links a {
        color: rgba(255, 255, 255, 0.65);
        font-size: 13px;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-bottom-links a:hover {
        color: #daa520;
    }

    /* ========================================== */
    /* ========== MOBILE RESPONSIVE ========== */
    /* ========================================== */
    
    /* Tablet */
    @media (max-width: 991px) {
        footer {
            padding: 30px 0 15px;
        }

        .container {
            padding: 0 15px;
        }

        .footer-widget-title {
            font-size: 17px;
        }

        .footer-widget-title::after {
            width: 35px;
        }

        .footer-bottom-links {
            justify-content: center;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {
        footer {
            padding: 25px 0 15px;
        }

        .container {
            padding: 0 12px;
        }

        .footer-content {
            padding-top: 20px !important;
        }

        .footer-widget {
            text-align: center;
            padding: 0;
            margin-bottom: 20px;
        }

        .footer-widget-title {
            font-size: 16px;
            text-align: center;
            padding-bottom: 10px;
        }

        .footer-widget-title::after {
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
        }

        .footer-description {
            font-size: 13px;
            padding: 0 5px;
            text-align: center;
        }

        .footer-contact-small {
            text-align: center;
        }

        .footer-contact-small div {
            font-size: 13px;
        }

        .footer-links {
            text-align: center;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links li a {
            font-size: 13px;
        }

        /* Social Icons - Mobile */
        .social-icons {
            justify-content: center;
            gap: 10px;
        }

        .social-icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        /* Payment Methods - Mobile */
        .payment-methods {
            justify-content: center;
            gap: 10px;
        }

        .payment-methods i {
            font-size: 22px;
        }

        /* Footer Bottom - Mobile */
        .footer-bottom {
            padding-top: 20px;
            text-align: center;
        }

        .footer-copy {
            font-size: 12px;
            text-align: center;
        }

        .footer-bottom-links {
            justify-content: center;
            gap: 12px;
            margin-top: 5px;
        }

        .footer-bottom-links a {
            font-size: 12px;
        }

        /* Row spacing */
        .row.gy-4 {
            --bs-gutter-y: 1.5rem;
        }
    }

    /* Small Mobile */
    @media (max-width: 480px) {
        .container {
            padding: 0 10px;
        }

        footer {
            padding: 20px 0 10px;
        }

        .footer-widget-title {
            font-size: 15px;
        }

        .footer-description {
            font-size: 12px;
            padding: 0 2px;
        }

        .footer-contact-small div {
            font-size: 12px;
        }

        .social-icon {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .payment-methods i {
            font-size: 20px;
        }

        .footer-bottom-links {
            gap: 10px;
        }

        .footer-bottom-links a {
            font-size: 11px;
        }

        .footer-copy {
            font-size: 11px;
        }
    }

    /* ========== FIX FOR EXTRA SMALL SCREENS ========== */
    @media (max-width: 360px) {
        .container {
            padding: 0 8px;
        }

        .footer-widget-title {
            font-size: 14px;
        }

        .social-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .payment-methods i {
            font-size: 18px;
        }

        .footer-bottom-links {
            flex-direction: column;
            gap: 5px;
            align-items: center;
        }
    }
</style>
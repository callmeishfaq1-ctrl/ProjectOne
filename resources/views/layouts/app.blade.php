<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="HomeSpired - Your trusted destination for quality home essentials">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HomeSpired')</title>
    
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/logo/logo-1.jpg') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cross2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swipper.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ui-range-slider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            display: flex !important;
            flex-direction: column !important;
            min-height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif !important;
            font-size: 14px !important;
            line-height: 1.5 !important;
            color: #000000 !important;
            overflow-x: hidden !important;
            width: 100% !important;
            background: #ffffff;
        }
        
        main {
            flex: 1 !important;
            padding-bottom: 20px;
            overflow-x: hidden !important;
        }
        
        /* ===== TYPOGRAPHY ===== */
        h1, .h1 { font-size: 24px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        h2, .h2 { font-size: 22px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        h3, .h3 { font-size: 20px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        h4, .h4 { font-size: 18px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        h5, .h5 { font-size: 16px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        h6, .h6 { font-size: 14px !important; font-weight: 700 !important; color: #000000 !important; margin-bottom: 0.5rem !important; }
        
        p, span, div, li, td, th {
            font-size: 14px !important;
            font-weight: normal !important;
            color: #000000 !important;
        }
        
        a {
            font-size: 14px !important;
            color: #007bff;
            text-decoration: none !important;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: #0056b3;
            text-decoration: underline !important;
        }
        
        /* ===== PRODUCT NAME BLACK FIX ===== */
        .product-name,
        .product-title,
        .item-title,
        .content-title,
        .bz-shop-item-list-hover-title,
        .bz-item-title,
        .product-name a,
        .product-title a,
        .item-title a,
        .content-title a,
        .bz-shop-item-list-hover-title a,
        .bz-item-title a {
            color: #000000 !important;
            font-weight: 700 !important;
            text-decoration: none !important;
        }

        .product-title a:hover, .product-name a:hover {
            color: #333333 !important;
        }
        
        /* ===== BUTTONS ===== */
        .btn, button {
            font-size: 14px !important;
            font-weight: 500 !important;
            border-radius: 8px !important;
            transition: all 0.3s ease !important;
        }
        
        .btn:active, button:active {
            transform: scale(0.98);
        }
        
        /* ===== FORM ELEMENTS ===== */
        input, select, textarea, label {
            font-size: 14px !important;
            color: #000000 !important;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #daa520;
        }
        
        ::placeholder {
            color: #666666 !important;
        }
        
        /* ===== PRICE STYLES ===== */
        .price, .product-price, .item-price,
        .price-bottom, .bz-shop-item-list-hover-price span,
        .regular-price, .original-price {
            font-size: 18px !important;
            font-weight: bold !important;
            color: #000000 !important;
        }
        
        body:not(.home) .product-price,
        body:not(.home) .price,
        body:not(.home) .item-price,
        body:not(.home) .price-bottom,
        body:not(.home) .regular-price,
        body:not(.home) .sale-price,
        body:not(.home) .onsale-price,
        body:not(.home) .price-sale,
        body:not(.home) .discount-price {
            color: #ffff00 !important; 
            font-weight: bold !important;
        }
        
        .sale-price, .discount-price, .price-sale, .onsale-price {
            color: #daa520 !important;
            font-weight: bold !important;
        }
        
        del, .text-muted, .old-price {
            font-size: 14px !important;
            color: #666666 !important;
            font-weight: normal !important;
        }
        
        /* ===== TOP BAR/TIMER ===== */
        .sale-timer-bar, .header-top, .announcement-bar {
            background-color: #000000 !important;
            color: #ffffff !important;
        }
        
        .sale-timer-bar *, .header-top * {
            color: #ffffff !important;
        }
        
        .timer-countdown, .days, .hours, .minutes, .seconds {
            color: #daa520 !important;
            font-weight: bold !important;
        }
        
        /* ===== FOOTER ===== */
        footer, .footer-area, .main-footer {
            color: #ffffff !important;
            background: #1a1a1a !important;
        }
        
        footer *, .footer-area * {
            color: #ffffff !important;
        }
        
        /* ===== SALE BADGE ===== */
        .sale-badge {
            display: block !important;
            position: absolute !important;
            top: 10px !important;
            left: 10px !important;
            background: #daa520 !important;
            color: #000000 !important;
            padding: 5px 10px !important;
            border-radius: 3px !important;
            font-size: 12px !important;
            font-weight: bold !important;
            z-index: 10 !important;
        }
        
        /* ===== COOKIE CONSENT BANNER ===== */
        #cookieConsentBanner {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: #1e1e1e;
            color: white;
            padding: 20px 0;
            z-index: 9999;
            display: none;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp { from { transform: translateY(100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .cookie-content { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        .cookie-text p { margin: 0; font-size: 14px !important; color: white !important; }
        .cookie-btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; transition: opacity 0.3s ease; }
        .cookie-btn-accept { background: #28a745; color: white; }
        .cookie-btn-accept:active { transform: scale(0.98); }
        
        /* ===== ONLINE COUNTER ===== */
        #live-online-counter {
            position: fixed;
            bottom: 20px;
            right: 15px;
            background: #daa520;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            z-index: 9998;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        #live-online-counter:hover {
            transform: scale(1.05);
        }
        
        #live-online-counter:active {
            transform: scale(0.98);
        }
        
        /* ===== MOBILE RESPONSIVE STYLES ===== */
        @media (max-width: 768px) {
            body {
                font-size: 13px !important;
            }
            
            h1, .h1 { font-size: 20px !important; }
            h2, .h2 { font-size: 18px !important; }
            h3, .h3 { font-size: 16px !important; }
            h4, .h4 { font-size: 15px !important; }
            h5, .h5 { font-size: 14px !important; }
            
            p, span, div, li, td, th {
                font-size: 13px !important;
            }
            
            .container {
                padding-left: 12px !important;
                padding-right: 12px !important;
                width: 100% !important;
            }
            
            .row {
                margin-left: -8px !important;
                margin-right: -8px !important;
            }
            
            [class*="col-"] {
                padding-left: 8px !important;
                padding-right: 8px !important;
            }
            
            .btn, button {
                font-size: 13px !important;
                padding: 10px 16px !important;
                min-height: 44px;
            }
            
            input, select, textarea {
                font-size: 16px !important;
                padding: 10px 12px !important;
            }
            
            #live-online-counter {
                bottom: 15px;
                right: 10px;
                padding: 6px 10px;
                font-size: 11px;
            }
            
            #live-online-counter i {
                font-size: 10px;
            }
            
            .cookie-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .cookie-buttons {
                width: 100%;
            }
            
            .cookie-btn {
                width: 100%;
                padding: 12px;
                font-size: 14px;
            }
            
            .footer-widget {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .footer-widget-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-links li a {
                justify-content: center;
            }
            
            .social-icons {
                justify-content: center;
                margin-top: 15px;
            }
            
            .footer-bottom-links {
                flex-direction: column;
                gap: 8px;
                text-align: center;
                margin-top: 15px;
            }
            
            .footer-copyright-text {
                text-align: center !important;
            }
            
            .payment-methods {
                text-align: center;
            }
        }
        
        /* Small Mobile Devices (max-width: 480px) */
        @media (max-width: 480px) {
            .container {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            
            .row {
                margin-left: -6px !important;
                margin-right: -6px !important;
            }
            
            [class*="col-"] {
                padding-left: 6px !important;
                padding-right: 6px !important;
            }
            
            #live-online-counter {
                bottom: 10px;
                right: 8px;
                padding: 5px 8px;
                font-size: 10px;
            }
            
            .btn, button {
                font-size: 12px !important;
                padding: 8px 12px !important;
            }
            
            h1, .h1 { font-size: 18px !important; }
            h2, .h2 { font-size: 16px !important; }
            
            .price, .product-price {
                font-size: 15px !important;
            }
        }
        
        /* Tablet Devices */
        @media (min-width: 769px) and (max-width: 1024px) {
            .container {
                max-width: 960px !important;
            }
            
            #live-online-counter {
                bottom: 25px;
                right: 20px;
                padding: 8px 12px;
            }
        }
        
        /* Desktop Devices */
        @media (min-width: 1025px) {
            .container {
                max-width: 1200px !important;
            }
        }
        
        /* Fix for 100vh issue on mobile browsers */
        @supports (-webkit-touch-callout: none) {
            body {
                min-height: -webkit-fill-available !important;
            }
        }
        
        /* Touch-friendly tap targets */
        a, button, .btn, .thumbnail-item, .social-icon, .carousel-control-prev, .carousel-control-next {
            min-height: 44px;
            min-width: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Prevent horizontal scroll */
        .overflow-hidden {
            overflow-x: hidden !important;
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Image responsiveness */
        img {
            max-width: 100%;
            height: auto;
        }
        
        /* Card hover effect for desktop only */
        @media (min-width: 769px) {
            .product-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            }
        }
        
        /* Mobile card styling */
        @media (max-width: 768px) {
            .product-card {
                margin-bottom: 15px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            }
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #daa520;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Modal mobile fixes */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 10px;
            }
            
            .modal-content {
                border-radius: 12px;
            }
        }
    </style>
    
    @stack('styles')
</head>
    
<body class="@if(Request::is('/') || Request::is('home')) home @endif">
    @include('layouts.header')

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/swipper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/odometer.min.js') }}"></script>
    <script src="{{ asset('assets/js/appear.min.js') }}"></script>
    <script src="{{ asset('assets/js/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Cookie Consent Banner -->
    <div id="cookieConsentBanner">
        <div class="container">
            <div class="cookie-content">
                <div class="cookie-text">
                    <p><strong>We use cookies to enhance your experience.</strong> <a href="{{ route('cookies') }}">Learn more</a></p>
                </div>
                <div class="cookie-buttons">
                    <button id="acceptAllBtn" class="cookie-btn cookie-btn-accept">Accept All</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Online Counter -->
    <div id="live-online-counter">
        <i class="fas fa-users me-1"></i> <span id="online-count">0</span> Online Now
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Force product names to black even if dynamic scripts load
            function fixColors() {
                const names = document.querySelectorAll('.product-name, .product-title, .item-title, .bz-item-title');
                names.forEach(name => {
                    name.style.setProperty('color', '#000000', 'important');
                    const link = name.querySelector('a');
                    if(link) link.style.setProperty('color', '#000000', 'important');
                });
            }
            fixColors();
            setTimeout(fixColors, 1000);
            
            // Track page view for online counter
            function trackPageView() {
                let sessionId = localStorage.getItem('session_id');
                if (!sessionId) {
                    sessionId = Math.random().toString(36).substring(2, 15);
                    localStorage.setItem('session_id', sessionId);
                }
                
                fetch('/api/track/page-view', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ session_id: sessionId })
                }).catch(error => console.log('Page view error:', error));
            }
            
            // Update online counter
            function updateOnlineCounter() {
                fetch('/api/track/online-count')
                    .then(response => response.json())
                    .then(data => {
                        const counter = document.getElementById('live-online-counter');
                        const countSpan = document.getElementById('online-count');
                        
                        if (counter && countSpan) {
                            countSpan.textContent = data.count || 0;
                            counter.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.log('Online counter error:', error);
                    });
            }
            
            // Update product views - ONLY IF ON PRODUCT PAGE
            function updateProductViews() {
                const productIdElement = document.querySelector('[data-product-id]');
                
                if (productIdElement) {
                    const productId = productIdElement.getAttribute('data-product-id');
                    
                    fetch(`/api/track/product/${productId}`)
                        .then(response => response.json())
                        .then(data => {
                            const viewsElement = document.getElementById('today-views');
                            if (viewsElement && data.views_today !== undefined) {
                                viewsElement.textContent = data.views_today;
                                if (data.views_today > 50) {
                                    viewsElement.style.color = '#EF4444';
                                } else if (data.views_today > 20) {
                                    viewsElement.style.color = '#daa520';
                                } else {
                                    viewsElement.style.color = '#6B7280';
                                }
                            }
                        })
                        .catch(error => {
                            console.log('Product views error:', error);
                        });
                }
            }
            
            // Initialize all
            trackPageView();
            updateOnlineCounter();
            updateProductViews();
            
            // Update every 30 seconds
            setInterval(updateOnlineCounter, 30000);
            setInterval(updateProductViews, 30000);
            
            // Update when page becomes visible
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    updateOnlineCounter();
                    updateProductViews();
                }
            });
            
            // Add loading class removal
            window.addEventListener('load', function() {
                document.body.classList.add('loaded');
            });
        });
    </script>
</body>
</html>
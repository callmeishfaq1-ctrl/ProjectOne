@extends('layouts.app')

@section('content')

<!-- ========== PRODUCT VIEW TRACKING ========== -->
<div style="display:none;" 
     id="tracking-data"
     data-product-id="{{ $product->id }}"
     data-csrf="{{ csrf_token() }}">
</div>

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Product Details</h3>
                        <span class="bz-breadcrumb-content-subtitle">View Complete Information</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <a href="{{ route('shop') }}">Shop</a>
                        <span>Product Details</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="product-details-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            
            <!-- Product Images Gallery -->
            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="product-gallery-container">
                    
                    <!-- Bootstrap Carousel Slider with Custom Controls -->
                    <div id="productImageCarousel" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner">
                            <!-- Main Image -->
                            <div class="carousel-item active">
                                <div class="main-image-container">
                                    <img src="{{ $product->main_image_url }}" 
                                         alt="{{ $product->name }}"
                                         class="img-fluid w-100"
                                         style="max-height: 500px; object-fit: contain; background: #f8f9fa;">
                                    
                                    @if($product->has_discount)
                                        <span class="sale-badge" style="position: absolute; top: 20px; left: 20px; background: #dc3545; color: white; padding: 8px 15px; border-radius: 5px; font-weight: bold;">
                                            -{{ $product->discount_percentage }}%
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Additional Images -->
                            @if($product->has_gallery)
                                @foreach($product->additional_images as $image)
                                <div class="carousel-item">
                                    <div class="main-image-container">
                                        <img src="{{ $image->image_url }}" 
                                             alt="{{ $image->alt_text ?? $product->name }}"
                                             class="img-fluid w-100"
                                             style="max-height: 500px; object-fit: contain; background: #f8f9fa;">
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        
                        <!-- Carousel Controls -->
                        @if($product->has_gallery && $product->additional_images->count() > 0)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productImageCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productImageCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        
                        <!-- Carousel Indicators -->
                        <div class="carousel-indicators position-absolute" style="bottom: 10px;">
                            <button type="button" data-bs-target="#productImageCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            @if($product->has_gallery)
                                @for($i = 1; $i <= min(3, $product->additional_images->count()); $i++)
                                <button type="button" data-bs-target="#productImageCarousel" data-bs-slide-to="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
                                @endfor
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    @if($product->has_gallery)
                    <div class="thumbnail-gallery mt-3">
                        <div class="row g-2">
                            <!-- Main image thumbnail -->
                            <div class="col-3">
                                <button type="button" class="thumbnail-item active p-0 border-0 bg-transparent" 
                                        data-bs-target="#productImageCarousel" 
                                        data-bs-slide-to="0">
                                    <img src="{{ $product->main_image_url }}" 
                                         alt="{{ $product->name }} - Main"
                                         class="img-fluid rounded border"
                                         style="height: 80px; width: 100%; object-fit: cover; cursor: pointer;">
                                </button>
                            </div>
                            
                            <!-- Gallery images thumbnails -->
                            @foreach($product->additional_images as $index => $image)
                            <div class="col-3">
                                <button type="button" class="thumbnail-item p-0 border-0 bg-transparent" 
                                        data-bs-target="#productImageCarousel" 
                                        data-bs-slide-to="{{ $index + 1 }}">
                                    <img src="{{ $image->image_url }}" 
                                         alt="{{ $image->alt_text ?? $product->name }}"
                                         class="img-fluid rounded border"
                                         style="height: 80px; width: 100%; object-fit: cover; cursor: pointer;">
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- If no gallery images, show only main image -->
                    @if(!$product->has_gallery)
                    <div class="alert alert-info mt-3">
                        <small><i class="fas fa-info-circle"></i> No additional images available</small>
                    </div>
                    @endif
                    
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="product-details-content">
                    
                    <!-- Product title -->
                    <h1 class="title mb-3">{{ $product->name }}</h1>
                    
                    <div class="price-wrap mt-20 mb-20">
                        @if($product->has_discount)
                            <span class="new-price text-danger fs-3 fw-bold">£ {{ number_format($product->price, 2) }}</span>
                            <span class="old-price text-muted text-decoration-line-through ms-2">£ {{ number_format($product->compare_price, 2) }}</span>
                            <span class="discount-badge bg-danger text-white px-2 py-1 rounded ms-2">{{ $product->discount_percentage }}% OFF</span>
                        @else
                            <span class="new-price fs-3 fw-bold">£ {{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <div class="product-stock mb-20">
                        @if($product->in_stock)
                            <span class="badge bg-{{ $product->stock_status_color }}">{{ $product->stock_status }}</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>

                    <div class="product-meta mt-30 mb-30">
                        <ul style="list-style: none; padding: 0;">
                            <li class="mb-2"><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</li>
                            <li class="mb-2"><strong>Category:</strong> 
                                <a href="{{ route('category.view', $product->category->slug ?? '') }}" class="text-primary">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </a>
                            </li>
                            <li class="mb-2"><strong>Images:</strong> {{ $product->gallery_count }} total</li>
                            
                            <!-- VIEWS TODAY - Live updating -->
                            <li class="mb-2" id="view-count-display">
                                <strong>Views Today:</strong> 
                                <span id="today-views" class="fw-bold" style="color: #28a745;">0</span>
                                <small class="text-muted ms-2">(Live updating)</small>
                            </li>
                            
                            @if($product->is_featured)
                                <li class="text-warning"><i class="fas fa-star"></i> Featured Product</li>
                            @endif
                            @if($product->is_trending)
                                <li class="text-info"><i class="fas fa-fire"></i> Trending Now</li>
                            @endif
                        </ul>
                    </div>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST" id="add-to-cart-form">
                        @csrf
                        
                        <div class="product-quantity-cart-action d-flex align-items-center gap-3 mb-30">
                            
                            <!-- Quantity with Increase/Decrease Buttons -->
                            <div class="product-quantity-box">
                                <label for="qty" class="fw-bold me-2">Qty:</label>
                                <div class="quantity-selector">
                                    <button type="button" class="btn-quantity btn-decrease" id="decreaseQty">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock_quantity }}" class="quantity-input" readonly>
                                    <button type="button" class="btn-quantity btn-increase" id="increaseQty">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            @if($product->in_stock)
                                <button type="submit" class="btn btn-lg add-to-cart-btn" style="background-color: #555; color: white; border: none;">
                                    <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                            @endif

                            <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-outline-danger btn-lg" title="Add to Wishlist">
                                <i class="far fa-heart"></i>
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
        
        <!-- Product Description Section -->
        @if($product->description)
        <div class="row mt-5">
            <div class="col-12">
                <div class="product-description-section">
                    <h3 class="mb-4 border-bottom pb-2">Product Description</h3>
                    
                    <div class="description-content" style="white-space: pre-line; line-height: 1.8;">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Related Products -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4 border-bottom pb-2">Related Products</h3>
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <div class="position-relative" style="height: 250px; background: #f8f9fa; border-radius: 8px 8px 0 0; overflow: hidden;">
                                <div class="h-100 d-flex">
                                    <div class="w-50 h-100 border-end">
                                        <a href="{{ route('product.details', $relatedProduct->id) }}">
                                            <img src="{{ $relatedProduct->main_image_url }}" 
                                                 alt="{{ $relatedProduct->name }}"
                                                 class="img-fluid w-100 h-100"
                                                 style="object-fit: cover;">
                                        </a>
                                    </div>
                                    
                                    <div class="w-50 h-100 d-flex flex-wrap">
                                        @php
                                            $additionalImages = $relatedProduct->additional_images->take(3);
                                            $imageCount = $additionalImages->count();
                                        @endphp
                                        
                                        @if($imageCount > 0)
                                            @foreach($additionalImages as $index => $image)
                                            <div class="{{ $imageCount == 1 ? 'w-100 h-100' : ($imageCount == 2 ? 'w-100 h-50' : 'w-50 h-50') }}">
                                                <img src="{{ $image->image_url }}" 
                                                     alt="{{ $image->alt_text ?? $relatedProduct->name }}"
                                                     class="img-fluid w-100 h-100"
                                                     style="object-fit: cover;">
                                            </div>
                                            @endforeach
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                                <span style="color: #666; font-size: 14px;">No additional images</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($relatedProduct->has_discount)
                                    <span class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 m-2 rounded">
                                        -{{ $relatedProduct->discount_percentage }}%
                                    </span>
                                @endif
                            </div>
                            
                            <div class="card-body">
                                <h6 class="card-title">
                                    <a href="{{ route('product.details', $relatedProduct->id) }}" class="text-dark text-decoration-none">
                                        {{ Str::limit($relatedProduct->name, 40) }}
                                    </a>
                                </h6>
                                <div class="price mb-2">
                                    @if($relatedProduct->has_discount)
                                        <span class="text-danger fw-bold">£ {{ number_format($relatedProduct->price, 2) }}</span>
                                        <small class="text-muted text-decoration-line-through ms-1">
                                            £ {{ number_format($relatedProduct->compare_price, 2) }}
                                        </small>
                                    @else
                                        <span class="fw-bold">£ {{ number_format($relatedProduct->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
    </div>
</section>

<style>
    /* Product Gallery Styles */
    .thumbnail-item {
        border: 2px solid transparent;
        border-radius: 8px;
        transition: all 0.3s ease;
        padding: 2px;
    }
    
    .thumbnail-item:hover, 
    .thumbnail-item.active {
        border-color: #daa520;
        transform: scale(1.05);
    }
    
    .main-image-container {
        position: relative;
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
        background: #f8f9fa;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .carousel-control-prev,
    .carousel-control-next {
        width: 40px;
        height: 40px;
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .carousel-control-prev {
        left: 15px;
    }
    
    .carousel-control-next {
        right: 15px;
    }
    
    .carousel-indicators button {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin: 0 5px;
        background-color: rgba(255, 255, 255, 0.5);
    }
    
    .carousel-indicators button.active {
        background-color: #daa520;
    }
    
    .product-card {
        transition: transform 0.3s ease;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
    }
    
    /* Quantity Selector Styles */
    .quantity-selector {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }
    
    .btn-quantity {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        color: #333;
    }
    
    .btn-quantity:hover {
        background: #daa520;
        color: white;
    }
    
    .btn-quantity:active {
        transform: scale(0.95);
    }
    
    .quantity-input {
        width: 50px !important;
        text-align: center;
        border: none;
        border-left: 1px solid #ddd;
        border-right: 1px solid #ddd;
        border-radius: 0;
        padding: 8px 0;
        font-size: 14px;
        font-weight: 600;
        background: #fff;
    }
    
    /* Remove spinner arrows from number input */
    .quantity-input::-webkit-inner-spin-button,
    .quantity-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    .quantity-input {
        -moz-appearance: textfield;
        appearance: textfield;
    }
    
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .main-image-container {
            min-height: 300px;
        }
        
        .thumbnail-item img {
            height: 60px !important;
        }
        
        .carousel-control-prev,
        .carousel-control-next {
            width: 35px;
            height: 35px;
        }
        
        .product-quantity-cart-action {
            flex-direction: column !important;
            gap: 15px !important;
        }
        
        .product-quantity-box {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
        }
        
        .quantity-selector {
            width: auto;
        }
        
        .btn-quantity {
            width: 44px;
            height: 44px;
            font-size: 16px;
        }
        
        .quantity-input {
            width: 60px !important;
            font-size: 16px;
        }
        
        .add-to-cart-btn {
            width: 100%;
            padding: 12px;
        }
        
        .product-quantity-cart-action .btn-outline-danger {
            width: 100%;
            padding: 12px;
            text-align: center;
        }
        
        .product-meta ul {
            padding: 0;
        }
        
        .product-meta li {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .product-meta li strong {
            min-width: 100px;
        }
        
        .price-wrap {
            text-align: center;
        }
        
        h1.title {
            font-size: 22px !important;
            text-align: center;
        }
    }
    
    @media (max-width: 576px) {
        .main-image-container {
            min-height: 250px;
        }
        
        .thumbnail-item img {
            height: 50px !important;
        }
        
        .carousel-control-prev,
        .carousel-control-next {
            width: 30px;
            height: 30px;
        }
        
        .carousel-indicators button {
            width: 8px;
            height: 8px;
        }
        
        .product-card .position-relative {
            height: 200px !important;
        }
        
        .btn-quantity {
            width: 40px;
            height: 40px;
        }
        
        .quantity-input {
            width: 50px !important;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productId = {{ $product->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const maxStock = {{ $product->stock_quantity }};
    
    // Quantity increase/decrease functionality
    const qtyInput = document.getElementById('qty');
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty');
    
    function updateQuantity(value) {
        let newValue = parseInt(value);
        if (isNaN(newValue)) newValue = 1;
        if (newValue < 1) newValue = 1;
        if (newValue > maxStock) newValue = maxStock;
        qtyInput.value = newValue;
    }
    
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(qtyInput.value);
            if (currentValue > 1) {
                updateQuantity(currentValue - 1);
            }
        });
    }
    
    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(qtyInput.value);
            if (currentValue < maxStock) {
                updateQuantity(currentValue + 1);
            } else {
                // Optional: Show alert when max stock reached
                Swal.fire({
                    title: 'Maximum Quantity',
                    text: `Only ${maxStock} items available in stock`,
                    icon: 'info',
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Touch events for mobile
    if (decreaseBtn) {
        decreaseBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            let currentValue = parseInt(qtyInput.value);
            if (currentValue > 1) {
                updateQuantity(currentValue - 1);
            }
        });
    }
    
    if (increaseBtn) {
        increaseBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            let currentValue = parseInt(qtyInput.value);
            if (currentValue < maxStock) {
                updateQuantity(currentValue + 1);
            } else {
                Swal.fire({
                    title: 'Maximum Quantity',
                    text: `Only ${maxStock} items available in stock`,
                    icon: 'info',
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Track product view
    function trackProductView() {
        fetch('/api/track/product-view', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.views_today !== undefined) {
                const viewsElement = document.getElementById('today-views');
                if (viewsElement) {
                    viewsElement.textContent = data.views_today;
                    if (data.views_today > 50) {
                        viewsElement.style.color = '#EF4444';
                    } else if (data.views_today > 20) {
                        viewsElement.style.color = '#daa520';
                    } else {
                        viewsElement.style.color = '#28a745';
                    }
                }
            }
        })
        .catch(error => console.log('Tracking error:', error));
    }
    
    // ========== CAROUSEL WITH AUTO-SLIDE AND PAUSE ON CLICK ==========
    let carouselInterval;
    let pauseTimeout;
    let isPaused = false;
    const AUTO_SLIDE_INTERVAL = 5000; // 5 seconds
    const PAUSE_DURATION = 10000; // 10 seconds pause after click
    
    const carouselElement = document.getElementById('productImageCarousel');
    let carouselInstance = null;
    
    function startAutoSlide() {
        if (carouselInterval) {
            clearInterval(carouselInterval);
        }
        
        carouselInterval = setInterval(() => {
            if (!isPaused && carouselInstance) {
                carouselInstance.next();
            }
        }, AUTO_SLIDE_INTERVAL);
    }
    
    function pauseAutoSlide() {
        isPaused = true;
        
        if (pauseTimeout) {
            clearTimeout(pauseTimeout);
        }
        
        // Resume after PAUSE_DURATION
        pauseTimeout = setTimeout(() => {
            isPaused = false;
        }, PAUSE_DURATION);
    }
    
    if (carouselElement) {
        // Initialize carousel without auto-slide (we'll control it manually)
        carouselInstance = new bootstrap.Carousel(carouselElement, {
            interval: false,
            wrap: true,
            touch: true
        });
        
        // Start auto-slide
        startAutoSlide();
        
        // Pause auto-slide when user interacts with carousel
        carouselElement.addEventListener('click', function(e) {
            const isControl = e.target.closest('.carousel-control-prev, .carousel-control-next, .carousel-indicators button');
            if (isControl) {
                pauseAutoSlide();
            }
        });
        
        // Also pause when clicking on the image itself (mobile touch)
        const mainImages = document.querySelectorAll('.main-image-container');
        mainImages.forEach(image => {
            image.addEventListener('click', function() {
                pauseAutoSlide();
            });
            image.addEventListener('touchstart', function() {
                pauseAutoSlide();
            });
        });
        
        // Pause on thumbnail click
        const thumbnailItems = document.querySelectorAll('.thumbnail-item');
        thumbnailItems.forEach(item => {
            item.addEventListener('click', function() {
                pauseAutoSlide();
            });
            item.addEventListener('touchstart', function() {
                pauseAutoSlide();
            });
        });
        
        // Resume auto-slide when carousel slide is complete
        carouselElement.addEventListener('slid.bs.carousel', function() {
            if (carouselInterval) {
                clearInterval(carouselInterval);
                startAutoSlide();
            }
        });
    }
    
    // Thumbnail click handler for navigation
    const thumbnailItems = document.querySelectorAll('.thumbnail-item');
    if (thumbnailItems.length && carouselInstance) {
        thumbnailItems.forEach((item, index) => {
            item.addEventListener('click', function() {
                carouselInstance.to(index);
                thumbnailItems.forEach(thumb => thumb.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }
    
    // Update active thumbnail when carousel slides
    if (carouselElement) {
        carouselElement.addEventListener('slid.bs.carousel', function(event) {
            const activeIndex = event.to;
            const thumbItems = document.querySelectorAll('.thumbnail-item');
            if (thumbItems.length) {
                thumbItems.forEach((thumb, idx) => {
                    if (idx === activeIndex) {
                        thumb.classList.add('active');
                    } else {
                        thumb.classList.remove('active');
                    }
                });
            }
        });
    }
    
    // Track product view on page load
    trackProductView();
    
    // Update every 30 seconds
    setInterval(trackProductView, 30000);
});
</script>

@endsection
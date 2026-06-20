@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; letter-spacing: 0.5px; color: #222;">Shopping Cart</h2>
            
            @if(empty($cart))
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x mb-4" style="color: #555;"></i>
                    <h4 class="mb-3" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 300; color: #555;">Your cart is empty</h4>
                    <a href="{{ route('shop') }}" class="btn px-4 py-2" 
                       style="background-color: #444; color: white; border: 1px solid #666; border-radius: 1px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400;">
                        Continue Shopping
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table" style="border: 1px solid #ccc;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Product Image</th>
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Product</th>
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Price</th>
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Quantity</th>
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Total</th>
                                <th style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; padding: 15px; border-bottom: 1px solid #ddd;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                                    @if(isset($item['image']) && $item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" style="height: 80px; width: 80px; object-fit: cover; border-radius: 5px;">
                                    @else
                                        <img src="{{ asset('assets/images/placeholder-product.jpg') }}" alt="No image" style="height: 80px; width: 80px; object-fit: cover; border-radius: 5px;">
                                    @endif
                                </td>
                                <td style="padding: 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                                    {{ $item['name'] }}
                                </td>
                                <td style="padding: 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                                    £{{ number_format($item['price'], 2) }}
                                </td>
                                <td style="padding: 15px;">
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-sm decrease-qty" data-id="{{ $id }}" 
                                                style="width: 32px; height: 32px; padding: 0; border: 1px solid #888; background: white; color: #555; display: flex; align-items: center; justify-content: center; border-radius: 2px; font-weight: normal;">
                                            <i class="fas fa-minus" style="font-size: 12px;"></i>
                                        </button>
                                        <input type="number" 
                                               class="form-control form-control-sm quantity-input mx-2" 
                                               value="{{ $item['quantity'] }}" 
                                               min="1" 
                                               max="99" 
                                               data-id="{{ $id }}"
                                               style="width: 60px; text-align: center; border: 1px solid #ccc; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 5px; color: #333;">
                                        <button type="button" class="btn btn-sm increase-qty" data-id="{{ $id }}"
                                                style="width: 32px; height: 32px; padding: 0; border: 1px solid #888; background: white; color: #555; display: flex; align-items: center; justify-content: center; border-radius: 2px; font-weight: normal;">
                                            <i class="fas fa-plus" style="font-size: 12px;"></i>
                                        </button>
                                    </div>
                                </td>
                                <td style="padding: 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333;">
                                    £{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </td>
                                <td style="padding: 15px;">
                                    <button class="btn btn-sm remove-from-cart" data-id="{{ $id }}"
                                            style="background: #666; color: white; border: 1px solid #666; padding: 6px 12px; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 13px; font-weight: 400;">
                                        <i class="fas fa-trash me-1"></i> Remove
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Order Summary -->
                <div class="mt-5">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card" style="border: 1px solid #ddd; border-radius: 3px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                <div class="card-body">
                                    <h5 style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400; margin-bottom: 20px; padding-bottom: 10px; color: #333;">
                                        Order Summary
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #555;">Promo Code</label>
                                                <div class="input-group">
                                                    <input type="text" 
                                                           class="form-control" 
                                                           id="promo_code" 
                                                           placeholder="Enter promo code"
                                                           style="border: 1px solid #ccc; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 8px 12px;">
                                                    <button class="btn" type="button" id="apply-promo"
                                                            style="background: #666; color: white; border: 1px solid #666; border-radius: 2px; padding: 8px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 400;">
                                                        Apply
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div style="background-color: #fafafa; padding: 20px; border: 1px solid #eee; border-radius: 3px;">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #555;">Subtotal:</span>
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #333;">£{{ number_format($subtotal, 2) }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #555;">Shipping:</span>
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #333;">£{{ number_format($shipping, 2) }}</span>
                                                </div>
                                                @if($discount > 0)
                                                <div class="d-flex justify-content-between mb-2" style="color: #27ae60;">
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px;">Discount:</span>
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px;">-£{{ number_format($discount, 2) }}</span>
                                                </div>
                                                @endif
                                                <div class="d-flex justify-content-between mt-3 pt-3 border-top" style="border-top: 1px solid #ddd !important;">
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 16px; font-weight: 500; color: #222;">Total:</span>
                                                    <span style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 16px; font-weight: 500; color: #222;">£{{ number_format($grandTotal, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mt-4 mt-lg-0">
                                <div class="d-flex flex-column gap-3">
                                    <a href="{{ route('shop') }}" class="btn py-2 text-center continue-shopping-btn"
                                       style="background: white; color: #555; border: 1px solid #aaa; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 12px; font-weight: 400; text-decoration: none;">
                                        Continue Shopping
                                    </a>
                                    <a href="{{ route('checkout') }}" class="btn py-2 text-center checkout-btn"
                                       style="background: #555; color: white; border: 1px solid #555; border-radius: 2px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 12px; font-weight: 400; text-decoration: none;">
                                        Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript for quantity buttons -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Button hover effects function
    const setupButtonHover = (button) => {
        button.addEventListener('mouseenter', function() {
            if(this.classList.contains('increase-qty') || this.classList.contains('decrease-qty')) {
                this.style.backgroundColor = '#666';
                this.style.color = 'white';
                this.style.borderColor = '#666';
            } else if(this.classList.contains('remove-from-cart')) {
                this.style.backgroundColor = '#d9534f';
                this.style.borderColor = '#d9534f';
            } else if(this.id === 'apply-promo') {
                this.style.backgroundColor = '#777';
                this.style.borderColor = '#777';
            } else if(this.classList.contains('continue-shopping-btn')) {
                this.style.backgroundColor = '#666';
                this.style.color = 'white';
                this.style.borderColor = '#666';
            } else if(this.classList.contains('checkout-btn')) {
                this.style.backgroundColor = '#444';
                this.style.borderColor = '#444';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            if(this.classList.contains('increase-qty') || this.classList.contains('decrease-qty')) {
                this.style.backgroundColor = 'white';
                this.style.color = '#555';
                this.style.borderColor = '#888';
            } else if(this.classList.contains('remove-from-cart')) {
                this.style.backgroundColor = '#666';
                this.style.borderColor = '#666';
            } else if(this.id === 'apply-promo') {
                this.style.backgroundColor = '#666';
                this.style.borderColor = '#666';
            } else if(this.classList.contains('continue-shopping-btn')) {
                this.style.backgroundColor = 'white';
                this.style.color = '#555';
                this.style.borderColor = '#aaa';
            } else if(this.classList.contains('checkout-btn')) {
                this.style.backgroundColor = '#555';
                this.style.borderColor = '#555';
            }
        });
    };

    // Apply hover effects to ALL buttons
    document.querySelectorAll('.increase-qty, .decrease-qty, .remove-from-cart, #apply-promo, .continue-shopping-btn, .checkout-btn').forEach(setupButtonHover);

    // Increase quantity
    document.querySelectorAll('.increase-qty').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const input = document.querySelector(`.quantity-input[data-id="${productId}"]`);
            input.value = parseInt(input.value) + 1;
            updateCartQuantity(productId, input.value);
        });
    });
    
    // Decrease quantity
    document.querySelectorAll('.decrease-qty').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const input = document.querySelector(`.quantity-input[data-id="${productId}"]`);
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateCartQuantity(productId, input.value);
            }
        });
    });
    
    // Input change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.getAttribute('data-id');
            const quantity = parseInt(this.value) || 1;
            if (quantity < 1) {
                this.value = 1;
            }
            updateCartQuantity(productId, this.value);
        });
    });
    
    // Remove item
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            if (confirm('Are you sure you want to remove this item?')) {
                removeFromCart(productId);
            }
        });
    });
    
    // Apply promo code
    document.getElementById('apply-promo')?.addEventListener('click', function() {
        const promoCode = document.getElementById('promo_code').value;
        if (promoCode === 'WELCOME10') {
            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    promo_code: promoCode
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Discount applied!');
                    location.reload();
                }
            });
        } else if (promoCode) {
            alert('Invalid promo code');
        } else {
            alert('Please enter a promo code');
        }
    });
    
    // Update cart quantity via AJAX
    function updateCartQuantity(productId, quantity) {
        fetch('{{ route("cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id: productId,
                quantity: parseInt(quantity)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating cart');
        });
    }
    
    // Remove from cart via AJAX
    function removeFromCart(productId) {
        fetch('{{ route("cart.remove") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to remove item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing item');
        });
    }
});
</script>

<style>
/* Light grey/black borders */
.table {
    border: 1px solid #ddd !important;
}

.table th, .table td {
    border-color: #eee !important;
}

.btn, .form-control, .card {
    border: 1px solid #ccc !important;
}

/* Clean, classic styling */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.table th {
    font-weight: 400;
    text-transform: none;
    border-bottom: 1px solid #ddd;
    background-color: #f9f9f9;
}

.btn {
    transition: all 0.2s ease;
    text-transform: none;
    font-weight: 400;
    border-radius: 2px;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.form-control {
    border-radius: 2px;
    border: 1px solid #ccc;
}

.form-control:focus {
    border-color: #888;
    box-shadow: 0 0 0 0.15rem rgba(136, 136, 136, 0.1);
    outline: none;
}

/* Remove spin buttons from number input */
.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.quantity-input {
    -moz-appearance: textfield;
}

/* Clean card styling */
.card {
    border-radius: 3px;
    border: 1px solid #ddd;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    background: white;
}

/* Simple, clean typography */
h2, h4, h5, h6 {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 400;
    letter-spacing: 0.5px;
    color: #222;
}

/* Table row borders */
.table tbody tr {
    border-bottom: 1px solid #eee;
}

/* Promo code input group */
.input-group .form-control {
    border-right: none;
}

.input-group .btn {
    border-left: none;
}

/* Action buttons */
.remove-from-cart:hover {
    background-color: #d9534f !important;
    border-color: #d9534f !important;
}

/* Subtle text colors */
.text-muted {
    color: #777 !important;
}

/* Background colors */
.bg-light {
    background-color: #f9f9f9 !important;
}
</style>
@endsection
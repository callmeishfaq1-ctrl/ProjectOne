@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Your Shopping Cart</h1>
    
    @if(empty($cart))
        <div class="alert alert-info">
            Your cart is empty. <a href="{{ route('shop.index') }}">Continue Shopping</a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $details)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset($details['image'] ?? 'images/default.jpg') }}" 
                                                 class="img-thumbnail me-3" width="80" alt="{{ $details['name'] }}">
                                            <div>
                                                <h6 class="mb-1">{{ $details['name'] }}</h6>
                                                <small class="text-muted">{{ $details['description'] ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>£{{ number_format($details['price'], 2) }}</td>
                                    <td>
                                        <input type="number" 
                                               class="form-control form-control-sm quantity-input" 
                                               data-id="{{ $id }}"
                                               value="{{ $details['quantity'] }}" 
                                               min="1" 
                                               style="width: 80px;">
                                    </td>
                                    <td>£{{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger remove-from-cart" 
                                                data-id="{{ $id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>£{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>VAT (20%):</span>
                            <span>£{{ number_format($vat, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>£{{ number_format($shipping, 2) }}</span>
                        </div>
                        @if($discount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount:</span>
                            <span>-£{{ number_format($discount, 2) }}</span>
                        </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span class="text-primary">£{{ number_format($grandTotal, 2) }}</span>
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary w-100 mb-2">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">
                                <i class="fas fa-lock me-2"></i>Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Update quantity
    $('.quantity-input').on('change', function() {
        var id = $(this).data('id');
        var quantity = $(this).val();
        
        $.ajax({
            url: "{{ route('cart.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                quantity: quantity
            },
            success: function(response) {
                if(response.success) {
                    location.reload();
                }
            }
        });
    });
    
    // Remove item
    $('.remove-from-cart').on('click', function() {
        var id = $(this).data('id');
        
        if(confirm("Are you sure you want to remove this item?")) {
            $.ajax({
                url: "{{ route('cart.remove') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function(response) {
                    if(response.success) {
                        location.reload();
                    }
                }
            });
        }
    });
});
</script>
@endpush
@endsection
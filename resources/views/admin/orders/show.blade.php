@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Order Details (ID: #{{ $order->id }})</h4>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                        <div class="col-md-6 border-end">
                            <h5 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Customer Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 30%;">Full Name:</th>
                                    <td>{{ $order->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $order->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>{{ $order->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td>{{ $order->address }}, {{ $order->city }} - {{ $order->postal_code }}</td>
                                </tr>
                                <tr>
                                    <th>Order Date:</th>
                                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Current Status:</th>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info text-dark">Processing</span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-shopping-cart me-2"></i>Order Items</h5>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Image</th>
                                            <th>Product Name</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td style="width: 60px;">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $item->product_name }}
                                                @if($item->product && $item->product->sku)
                                                    <br><small class="text-muted">{{ $item->product->sku }}</small>
                                                @endif
                                            </td>
                                            <td>Rs. {{ number_format($item->price) }}</td>
                                            <td>x {{ $item->quantity }}</td>
                                            <td class="fw-bold">Rs. {{ number_format($item->price * $item->quantity) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end mt-3">
                                <h5>Grand Total: <span class="text-success fw-bold display-6">Rs. {{ number_format($order->total_amount) }}</span></h5>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Update Order Status</h5>
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="d-flex align-items-center gap-3">
                        @csrf
                        <select name="status" class="form-select w-auto">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending Verification</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed (Delivered)</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-dark">Update Status</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
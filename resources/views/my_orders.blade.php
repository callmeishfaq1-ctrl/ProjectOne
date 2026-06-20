@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">My Orders</h3>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>History</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pt-100 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                
                @if($orders->isEmpty())
                    <div class="text-center py-5 border rounded">
                        <i class="far fa-shopping-bag fa-3x text-muted mb-3"></i>
                        <h3>You haven't placed any orders yet!</h3>
                        <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Start Shopping</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td class="fw-bold">#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>Rs. {{ number_format($order->total_amount) }}</td>
                                    
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending Approval</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info text-white">Processing</span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success">Delivered</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('my.orders.view', $order->id) }}" class="btn btn-sm btn-outline-dark">
                                            View Items
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
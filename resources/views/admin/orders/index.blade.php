@extends('layouts.admin')

@section('content')

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Orders</h5>
                <h3>{{ $orders->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5>Pending Verification</h5>
                <h3>{{ $orders->where('status', 'pending')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Processing</h5>
                <h3>{{ $orders->where('status', 'processing')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Completed</h5>
                <h3>{{ $orders->where('status', 'completed')->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Manage Customer Orders</h4>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer Info</th>
                    <th>Total Amount</th>
                    <th>Current Status</th>
                    <th>Update Status</th> <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>
                        <strong>{{ $order->name }}</strong> <br>
                        <small class="text-muted">{{ $order->phone }}</small> <br>
                        <small class="text-muted">{{ $order->created_at->format('d M Y') }}</small>
                    </td>
                    <td><span class="fw-bold text-success">Rs. {{ number_format($order->total_amount) }}</span></td>
                    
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

                    <td>
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="d-flex">
                            @csrf
                            <select name="status" class="form-select form-select-sm me-2" style="width: 130px;">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-dark"><i class="fas fa-check"></i></button>
                        </form>
                    </td>

                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No orders found yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
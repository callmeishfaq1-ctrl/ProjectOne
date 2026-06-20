@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3 mt-3">
    <h2>Products List</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped bg-white align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td style="width: 80px; text-align: center;">
                        <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" style="object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                    </td>
                    
                    <td>
                        <strong>{{ $product->name }}</strong> 
                        <br> 
                        <small class="text-muted">{{ $product->sku }}</small>
                    </td>
                    
                    <td>
                        <span class="badge bg-secondary">{{ $product->category->name ?? 'None' }}</span>
                    </td>
                    
                    <td>
                        @if($product->sale_price)
                            <del class="text-danger small">Rs. {{ number_format($product->price) }}</del> 
                            <br> 
                            <span class="fw-bold text-success">Rs. {{ number_format($product->sale_price) }}</span>
                        @else
                            <span class="fw-bold">Rs. {{ number_format($product->price) }}</span>
                        @endif
                    </td>
                    
                    <td>
                        @if($product->is_featured) 
                            <span class="badge bg-warning text-dark" style="font-size: 10px;">Featured</span> 
                        @endif
                        @if($product->is_trending) 
                            <span class="badge bg-info text-white" style="font-size: 10px;">Trending</span> 
                        @endif
                    </td>
                    
                    <td>
                        <div class="d-flex gap-2"> <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Kya aap waqai is product ko delete karna chahte hain?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($products->isEmpty())
    <div class="text-center p-5">
        <h4 class="text-muted">No products found.</h4>
        <p>Click "Add New Product" to start.</p>
    </div>
@endif

@endsection
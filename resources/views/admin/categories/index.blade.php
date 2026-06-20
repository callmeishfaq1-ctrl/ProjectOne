@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3 mt-3">
    <h2>Categories List</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Category
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped bg-white align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Parent Category</th>
                    <th>Status</th>
                    <th style="width: 180px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    
                    <td><strong>{{ $cat->name }}</strong></td>
                    
                    <td>
                        @if($cat->parent)
                            <span class="badge bg-secondary">{{ $cat->parent->name }}</span>
                        @else
                            <span class="badge bg-success">Main Category</span>
                        @endif
                    </td>
                    
                    <td>
                        @if($cat->is_active)
                            <span class="badge bg-primary">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    
                    <td>
                        <div class="d-flex gap-2">
                            
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-info btn-sm text-white" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Kya aap waqai is category ko delete karna chahte hain?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i> Delete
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

@if($categories->isEmpty())
    <div class="text-center p-5">
        <h4 class="text-muted">No categories found.</h4>
        <p>Click "Add New Category" to start.</p>
    </div>
@endif

@endsection
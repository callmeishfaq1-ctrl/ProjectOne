@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header bg-warning text-dark d-flex justify-content-between">
        <h4>Edit Product: {{ $product->name }}</h4>
        <a href="{{ route('admin.products.index') }}" class="btn btn-light btn-sm">Back</a>
    </div>
    <div class="card-body">
        
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        @foreach($categories as $mainCat)
                            <optgroup label="{{ $mainCat->name }}">
                                <option value="{{ $mainCat->id }}" {{ $product->category_id == $mainCat->id ? 'selected' : '' }}>
                                    {{ $mainCat->name }} (Main)
                                </option>
                                @foreach($mainCat->children as $subCat)
                                    <option value="{{ $subCat->id }}" {{ $product->category_id == $subCat->id ? 'selected' : '' }}>
                                        &nbsp;&nbsp; ↳ {{ $subCat->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Price ($)</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Sale Price ($)</label>
                    <input type="number" name="sale_price" value="{{ $product->sale_price }}" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Current Image:</label><br>
                    <img src="{{ asset('storage/' . $product->image) }}" width="100" class="img-thumbnail mb-2">
                    <br>
                    <label>Change Image (Optional)</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label">Featured</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="is_trending" value="1" {{ $product->is_trending ? 'checked' : '' }}>
                        <label class="form-check-label">Trending</label>
                    </div>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
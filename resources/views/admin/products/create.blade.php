@extends('layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header bg-success text-white d-flex justify-content-between">
        <h4>Upload New Product</h4>
        <a href="{{ route('admin.products.index') }}" class="btn btn-light btn-sm">Back to List</a>
    </div>
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        
                        @foreach($categories as $mainCat)
                            <optgroup label="{{ $mainCat->name }}">
                                
                                <option value="{{ $mainCat->id }}">Save in {{ $mainCat->name }} (Main)</option>

                                @foreach($mainCat->children as $subCat)
                                    <option value="{{ $subCat->id }}">&nbsp;&nbsp; ↳ {{ $subCat->name }}</option>
                                @endforeach
                            
                            </optgroup>
                        @endforeach

                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Price ($)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Sale Price ($) - Optional</label>
                    <input type="number" name="sale_price" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                        <label class="form-check-label">Featured (Show in Slider)</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="is_trending" value="1">
                        <label class="form-check-label">Trending (Show in Hot List)</label>
                    </div>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">Upload Product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
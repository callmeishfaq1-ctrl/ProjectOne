@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4>Add New Category</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Men, Women, Kids" required>
            </div>

            <div class="mb-3">
                <label>Parent Category (Optional)</label>
                <select name="parent_id" class="form-control">
                    <option value="">-- Main Category --</option>
                    @foreach($mainCategories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <small>Agar "Men" ya "Women" bana rahe hain to isay khali chorein.</small>
            </div>

            <button type="submit" class="btn btn-success">Save Category</button>
        </form>
    </div>
</div>
@endsection
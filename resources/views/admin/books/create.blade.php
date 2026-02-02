@extends('layouts.admin')

@section('title', 'Add Book')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">Add New Book</h3>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.books.store') }}">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Book Title</label>
                <input type="text" class="form-control" id="title" name="title"
                       placeholder="Enter book title" required>
            </div>

            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author"
                       placeholder="Enter author name" required>
            </div>

            {{-- ✅ CATEGORY DROPDOWN YAHAN ADD HOGA --}}
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="total_stock" class="form-label">Total Stock</label>
                <input type="number" class="form-control" id="total_stock"
                       name="total_stock" placeholder="Enter total stock"
                       min="1" required>
            </div>

            <button type="submit" class="btn btn-success">Save Book</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

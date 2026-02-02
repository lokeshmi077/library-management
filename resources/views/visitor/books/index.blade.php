@extends('layouts.visitor')

@section('title', 'Available Books')

@section('content')

<div class="row mb-3">
    <div class="col-md-12">
        <h2 class="mb-3">Available Books</h2>

        <form method="GET" action="{{ route('visitor.books.index') }}" class="d-flex align-items-center gap-2 mb-3">
            <select name="category_id" class="form-select w-auto">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm">Filter</button>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span>Total Books: {{ $books->count() }}</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Available Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->category->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ $book->available_stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $book->available_stock }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($book->available_stock > 0)
                                            <form method="POST" action="{{ route('visitor.books.reserve', $book->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-success">Reserve</button>
                                            </form>
                                        @else
                                            <span class="text-muted">Not Available</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No books available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

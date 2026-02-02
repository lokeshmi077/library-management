@extends('layouts.admin')
@section('title','Edit Category')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-header bg-warning text-dark">Edit Category</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.update', $category->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
            </div>
            <button class="btn btn-warning">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

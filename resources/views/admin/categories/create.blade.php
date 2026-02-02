@extends('layouts.admin')
@section('title','Add Category')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-header bg-primary text-white">Add New Category</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button class="btn btn-success">Save</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

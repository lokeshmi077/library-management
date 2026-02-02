@extends('layouts.visitor')
@section('title','Borrowing History')
@section('content')

<h2>Your Borrowing History</h2>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Book</th>
            <th>Category</th>
            <th>Status</th>
            <th>Borrowed Date</th>
            <th>Return Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $b)
        <tr>
            <td>{{ $b->book->title }}</td>
            <td>{{ $b->book->category->name ?? '-' }}</td>
            <td>{{ ucfirst($b->status) }}</td>
            <td>{{ $b->created_at->format('d M Y') }}</td>
            <td>{{ $b->returned_at ? $b->returned_at->format('d M Y') : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection

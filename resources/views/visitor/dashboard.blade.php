@extends('layouts.visitor')

@section('title', 'Visitor Dashboard')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Welcome back, {{ auth()->user()->name }} 👋</h4>
            <small class="text-muted">Here’s what’s happening with your books</small>
        </div>

        <a href="{{ route('visitor.history') }}" class="btn btn-outline-primary btn-sm">
            Borrowing History
        </a>
    </div>

    {{-- Cards --}}
    <div class="row g-4">

        {{-- Browse Books --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-2">📚 Browse Books</h5>
                    <p class="text-muted small">
                        View and reserve available books
                    </p>
                    <a href="{{ route('visitor.books.index') }}" class="btn btn-success btn-sm">
                        View Books
                    </a>
                </div>
            </div>
        </div>

        {{-- Overdue Books --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">⏰ Overdue Books</h5>

                    @php
                        $overdue = auth()->user()
                            ->bookings()
                            ->with('book.category')
                            ->where('status','borrowed')
                            ->get()
                            ->filter(fn($b) => $b->isOverdue());
                    @endphp

                    @if($overdue->count())
                        <span class="badge bg-danger mb-2">
                            {{ $overdue->count() }} Overdue
                        </span>

                        <div class="table-responsive mt-2" style="max-height: 220px">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Book</th>
                                        <th>Borrowed</th>
                                        <th>Days</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach($overdue as $b)
                                        <tr>
                                            <td>{{ $b->book->title }}</td>
                                            <td>{{ $b->created_at->format('d M') }}</td>
                                            <td class="text-danger fw-semibold">
                                                {{ $b->created_at->diffInDays(now()) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <span class="badge bg-success">
                            No overdue books 🎉
                        </span>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

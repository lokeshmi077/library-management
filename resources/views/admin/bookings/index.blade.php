@extends('layouts.admin')

@section('title', 'Book Transactions')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Book Transactions</h4>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>User</th>
                        <th>Book</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->book->title }}</td>
                            <td>
                                @if($booking->status === 'reserved')
                                    <span class="badge bg-warning text-dark">Reserved</span>
                                @elseif($booking->status === 'borrowed')
                                    <span class="badge bg-primary">Borrowed</span>
                                @else
                                    <span class="badge bg-success">Returned</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->status === 'reserved')
                                    <form method="POST" action="{{ route('admin.bookings.borrow', $booking->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-primary">
                                            Mark Borrowed
                                        </button>
                                    </form>
                                @endif

                                @if($booking->status === 'borrowed')
                                    <form method="POST" action="{{ route('admin.bookings.return', $booking->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-success">
                                            Mark Returned
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No transactions found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

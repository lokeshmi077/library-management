@extends('layouts.admin')

@section('title', 'Reports')

@section('content')

<div class="row">

    <!-- Top Books -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Top 10 Most Read Books</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Book</th>
                                <th>Times Borrowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topBooks as $b)
                                <tr>
                                    <td>{{ $b->book->title }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            {{ $b->total }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        No data available
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Readers -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Top 10 Active Readers</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Books Borrowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topReaders as $r)
                                <tr>
                                    <td>{{ $r->user->name }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $r->total }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        No data available
                                    </td>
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

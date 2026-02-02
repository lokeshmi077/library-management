<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Library Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.books.index') }}">Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.bookings.index') }}">Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.reports') }}">Reports</a>
                </li>
            </ul>
            <span class="navbar-text me-3">
                {{ auth()->user()->name }}
            </span>
            <form class="d-inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">

    <h1 class="mb-4">Dashboard</h1>

    <div class="card">
        <div class="card-header bg-danger text-white">
            Overdue Books
        </div>
        <div class="card-body">
            @php
                $overdue = \App\Models\Booking::with('book','user')
                            ->where('status','borrowed')
                            ->get()
                            ->filter(fn($b) => $b->isOverdue());
            @endphp

            @if($overdue->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Book</th>
                                <th>Borrowed By</th>
                                <th>Days Borrowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overdue as $b)
                            <tr>
                                <td>{{ $b->book->title }}</td>
                                <td>{{ $b->user->name }}</td>
                                <td>{{ $b->created_at->diffInDays(now()) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-success">No overdue books</p>
            @endif
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

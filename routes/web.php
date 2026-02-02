<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Visitor\BookController as VisitorBookController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('books', BookController::class)
        ->names('admin.books');

    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('admin.bookings.index');

    Route::post('/bookings/{booking}/borrow', [BookingController::class, 'borrow'])
        ->name('admin.bookings.borrow');

    Route::post('/bookings/{booking}/return', [BookingController::class, 'return'])
        ->name('admin.bookings.return');

    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');

    Route::resource('categories', CategoryController::class);

});


Route::middleware(['auth', 'visitor'])->prefix('visitor')->group(function () {

    Route::get('/dashboard', function () {
        return view('visitor.dashboard');
    })->name('visitor.dashboard');


    Route::get('/books', [VisitorBookController::class, 'index'])->name('visitor.books.index');
    Route::post('/books/{book}/reserve', [VisitorBookController::class, 'reserve'])
        ->name('visitor.books.reserve');

            Route::get('history', [VisitorBookController::class, 'history'])->name('visitor.history');

});


require __DIR__ . '/auth.php';

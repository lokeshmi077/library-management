<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['book','user'])
            ->whereIn('status',['reserved','borrowed'])
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function borrow(Booking $booking)
    {
        if ($booking->status !== 'reserved') {
            return back();
        }

        $booking->update([
            'status' => 'borrowed'
        ]);

        return back();
    }

    public function return(Booking $booking)
    {
        if ($booking->status !== 'borrowed') {
            return back();
        }

        $booking->update([
            'status' => 'returned'
        ]);

        $booking->book->increment('available_stock');

        return back();
    }
}

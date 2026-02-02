<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Booking;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')->where('available_stock', '>', 0);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = Category::all();

        return view('visitor.books.index', compact('books', 'categories'));
    }


    public function reserve(Book $book)
    {
        if ($book->available_stock <= 0) {
            return back();
        }

        $alreadyBooked = Booking::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['reserved', 'borrowed'])
            ->exists();

        if ($alreadyBooked) {
            return back();
        }

        Booking::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'status'  => 'reserved'
        ]);

        $book->decrement('available_stock');

        return back();
    }

    public function history()
    {
        $bookings = auth()->user()
            ->bookings()
            ->with('book.category')
            ->get();

        return view('visitor.bookings.history', compact('bookings'));
    }
}

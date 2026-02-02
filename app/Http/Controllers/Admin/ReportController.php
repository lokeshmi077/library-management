<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $topBooks = Booking::select('book_id', DB::raw('count(*) as total'))
            ->where('status','borrowed')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->with('book')
            ->limit(10)
            ->get();

        $topReaders = Booking::select('user_id', DB::raw('count(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->with('user')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact('topBooks','topReaders'));
    }
}


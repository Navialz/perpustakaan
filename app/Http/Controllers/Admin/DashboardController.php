<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan statistik
     */
    public function index()
    {
        $stats = [
            'total_books'      => Book::count(),
            'total_users'      => User::where('role', 'user')->count(),
            'total_borrowings' => Borrowing::count(),
            'active_borrowings'=> Borrowing::where('status', 'dipinjam')->count(),
        ];

        // 5 peminjaman terbaru
        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBorrowings'));
    }
}

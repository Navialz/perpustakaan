<?php
// app/Http/Controllers/User/DashboardController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_borrowings'  => $user->borrowings()->count(),
            'active_borrowings' => $user->borrowings()->where('status', 'dipinjam')->count(),
            'returned'          => $user->borrowings()->where('status', 'dikembalikan')->count(),
        ];

        // Peminjaman aktif user
        $activeBorrowings = $user->borrowings()
            ->with('book')
            ->where('status', 'dipinjam')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('stats', 'activeBorrowings'));
    }
}

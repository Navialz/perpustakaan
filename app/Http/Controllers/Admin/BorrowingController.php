<?php
// app/Http/Controllers/Admin/BorrowingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    /**
     * Daftar semua peminjaman
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by nama user atau judul buku
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('book', fn($q) => $q->where('title', 'like', "%{$search}%"));
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    /**
     * Konfirmasi pengembalian buku
     */
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya!');
        }

        // Update status peminjaman
        $borrowing->update([
            'status'      => 'dikembalikan',
            'return_date' => now()->toDateString(),
        ]);

        // Tambah stok buku kembali
        $borrowing->book->increment('stock');

        return back()->with('success', "Buku '{$borrowing->book->title}' berhasil dikonfirmasi dikembalikan!");
    }
}

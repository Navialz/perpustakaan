<?php
// app/Http/Controllers/User/BorrowingController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    /**
     * Riwayat peminjaman user
     */
    public function index()
    {
        $borrowings = auth()->user()
            ->borrowings()
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('user.borrowings.index', compact('borrowings'));
    }

    /**
     * Proses peminjaman buku
     */
    public function store(Request $request, Book $book)
    {
        // Cek stok buku
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku habis!');
        }

        // Cek apakah user sudah meminjam buku ini
        $alreadyBorrowed = $book->borrowings()
            ->where('user_id', auth()->id())
            ->where('status', 'dipinjam')
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum mengembalikannya!');
        }

        // Buat record peminjaman
        Borrowing::create([
            'user_id'     => auth()->id(),
            'book_id'     => $book->id,
            'borrow_date' => now()->toDateString(),
            'due_date'    => now()->addDays(7)->toDateString(), // tenggat 7 hari
            'status'      => 'dipinjam',
        ]);

        // Kurangi stok buku
        $book->decrement('stock');

        return redirect()->route('user.borrowings.index')
            ->with('success', "Buku '{$book->title}' berhasil dipinjam! Harap kembalikan sebelum " . now()->addDays(7)->format('d M Y') . '.');
    }

    /**
     * Detail peminjaman
     */
    public function show(Borrowing $borrowing)
    {
        // Pastikan peminjaman ini milik user yang login
        if ($borrowing->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.borrowings.show', compact('borrowing'));
    }
}

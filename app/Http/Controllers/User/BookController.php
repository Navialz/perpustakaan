<?php
// app/Http/Controllers/User/BookController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Daftar buku dengan search & filter
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Search by judul, penulis, atau penerbit
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        // Filter by tahun
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        // Filter buku tersedia saja
        if ($request->boolean('available')) {
            $query->where('stock', '>', 0);
        }

        $books = $query->latest()->paginate(12)->withQueryString();

        // Ambil tahun unik untuk dropdown filter
        $years = Book::distinct()->orderByDesc('year')->pluck('year');

        return view('user.books.index', compact('books', 'years'));
    }

    /**
     * Detail buku
     */
    public function show(Book $book)
    {
        // Cek apakah user sudah meminjam buku ini dan belum mengembalikan
        $alreadyBorrowed = $book->borrowings()
            ->where('user_id', auth()->id())
            ->where('status', 'dipinjam')
            ->exists();

        return view('user.books.show', compact('book', 'alreadyBorrowed'));
    }
}

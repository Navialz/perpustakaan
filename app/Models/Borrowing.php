<?php
// app/Models/Borrowing.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'due_date',
        'status',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'due_date'    => 'date',
    ];

    // =====================
    // Helper Methods
    // =====================

    /**
     * Cek apakah peminjaman sudah terlambat
     */
    public function isOverdue(): bool
    {
        return $this->status === 'dipinjam' && now()->gt($this->due_date);
    }

    /**
     * Hitung denda (Rp 1.000 per hari terlambat)
     */
    public function getFineAttribute(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        $daysLate = now()->diffInDays($this->due_date);
        return $daysLate * 1000;
    }

    // =====================
    // Relasi
    // =====================

    /**
     * Peminjaman milik seorang user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Peminjaman merujuk ke satu buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}

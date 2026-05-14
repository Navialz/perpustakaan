<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'stock',
        'cover',
        'description',
    ];

    // =====================
    // Helper Methods
    // =====================

    /**
     * Cek apakah buku tersedia untuk dipinjam
     */
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Ambil URL cover buku, gunakan placeholder jika tidak ada
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover && file_exists(storage_path('app/public/' . $this->cover))) {
            return asset('storage/' . $this->cover);
        }

        return 'https://via.placeholder.com/200x280/6c757d/ffffff?text=No+Cover';
    }

    // =====================
    // Relasi
    // =====================

    /**
     * Buku bisa punya banyak peminjaman
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}

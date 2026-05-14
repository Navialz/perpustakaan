<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================
        // Buat akun Admin
        // ==================
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ==================
        // Buat akun User
        // ==================
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $user2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // ==================
        // Buat Data Buku
        // ==================
        $booksData = [
            [
                'title'       => 'Laskar Pelangi',
                'author'      => 'Andrea Hirata',
                'publisher'   => 'Bentang Pustaka',
                'year'        => 2005,
                'stock'       => 5,
                'description' => 'Novel tentang semangat anak-anak Belitung dalam menggapai pendidikan.',
            ],
            [
                'title'       => 'Bumi Manusia',
                'author'      => 'Pramoedya Ananta Toer',
                'publisher'   => 'Lentera Dipantara',
                'year'        => 1980,
                'stock'       => 3,
                'description' => 'Kisah cinta Minke dan Annelies di era kolonial Belanda.',
            ],
            [
                'title'       => 'Negeri 5 Menara',
                'author'      => 'Ahmad Fuadi',
                'publisher'   => 'Gramedia',
                'year'        => 2009,
                'stock'       => 4,
                'description' => 'Perjalanan Alif dan sahabat di pondok pesantren Gontor.',
            ],
            [
                'title'       => 'Pulang',
                'author'      => 'Tere Liye',
                'publisher'   => 'Republika',
                'year'        => 2015,
                'stock'       => 6,
                'description' => 'Novel tentang balas dendam dan perjalanan seorang pemuda.',
            ],
            [
                'title'       => 'Dilan 1990',
                'author'      => 'Pidi Baiq',
                'publisher'   => 'Pastel Books',
                'year'        => 2014,
                'stock'       => 7,
                'description' => 'Kisah cinta remaja di Bandung tahun 1990-an.',
            ],
            [
                'title'       => 'Perahu Kertas',
                'author'      => 'Dee Lestari',
                'publisher'   => 'Bentang Pustaka',
                'year'        => 2009,
                'stock'       => 2,
                'description' => 'Kisah dua jiwa berbeda yang bertemu dan saling melengkapi.',
            ],
            [
                'title'       => 'Sang Pemimpi',
                'author'      => 'Andrea Hirata',
                'publisher'   => 'Bentang Pustaka',
                'year'        => 2006,
                'stock'       => 4,
                'description' => 'Kelanjutan Laskar Pelangi, mimpi Ikal dan Arai ke Eropa.',
            ],
            [
                'title'       => 'Harry Potter dan Batu Bertuah',
                'author'      => 'J.K. Rowling',
                'publisher'   => 'Gramedia',
                'year'        => 2000,
                'stock'       => 8,
                'description' => 'Petualangan Harry Potter di Hogwarts School of Witchcraft.',
            ],
        ];

        $books = [];
        foreach ($booksData as $data) {
            $books[] = Book::create($data);
        }

        // ==================
        // Buat Data Peminjaman
        // ==================
        Borrowing::create([
            'user_id'     => $user1->id,
            'book_id'     => $books[0]->id,
            'borrow_date' => now()->subDays(5),
            'due_date'    => now()->addDays(2),
            'status'      => 'dipinjam',
        ]);
        $books[0]->decrement('stock');

        Borrowing::create([
            'user_id'     => $user1->id,
            'book_id'     => $books[2]->id,
            'borrow_date' => now()->subDays(10),
            'due_date'    => now()->subDays(3),
            'return_date' => now()->subDays(3),
            'status'      => 'dikembalikan',
        ]);

        Borrowing::create([
            'user_id'     => $user2->id,
            'book_id'     => $books[1]->id,
            'borrow_date' => now()->subDays(3),
            'due_date'    => now()->addDays(4),
            'status'      => 'dipinjam',
        ]);
        $books[1]->decrement('stock');

        $this->command->info('✅ Seeder selesai! Akun yang tersedia:');
        $this->command->info('   Admin  : admin@gmail.com / password');
        $this->command->info('   User 1 : user@gmail.com  / password');
        $this->command->info('   User 2 : siti@gmail.com  / password');
    }
}

<?php
// database/factories/BookFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $authors = [
            'Andrea Hirata', 'Pramoedya Ananta Toer', 'Dee Lestari',
            'Tere Liye', 'Ahmad Fuadi', 'Raditya Dika', 'Pidi Baiq',
            'Habiburrahman El Shirazy', 'Asma Nadia', 'Dwitasari',
        ];

        $publishers = [
            'Gramedia', 'Bentang Pustaka', 'Republika', 'Mizan',
            'Erlangga', 'Balai Pustaka', 'Kompas', 'Grasindo',
        ];

        return [
            'title'       => $this->faker->sentence(rand(2, 5), false),
            'author'      => $this->faker->randomElement($authors),
            'publisher'   => $this->faker->randomElement($publishers),
            'year'        => $this->faker->numberBetween(1990, 2024),
            'stock'       => $this->faker->numberBetween(1, 15),
            'description' => $this->faker->paragraph(3),
            'cover'       => null,
        ];
    }
}

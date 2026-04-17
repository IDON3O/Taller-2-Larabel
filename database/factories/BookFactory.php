<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_name'        => fake()->sentence(3),
            'book_author_name' => fake()->name(),
            'book_price'       => fake()->randomFloat(2, 5, 200),
            'book_stock'       => fake()->numberBetween(0, 100),
            'book_status'      => fake()->boolean(),
            'book_barcode'     => fake()->bothify('####??####??'),
            'id_category'      => \App\Models\Category::inRandomOrder()->value('id_category'),
        ];
    }
}


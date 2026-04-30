<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'category' => fake()->randomElement(['Fiksi', 'Teknologi', 'Sains', 'Bisnis']),
            'description' => fake()->paragraph(),
            'published_year' => fake()->numberBetween(1990, 2026),
            'stock' => fake()->numberBetween(1, 10),
            'borrowed_count' => 0,
        ];
    }
}

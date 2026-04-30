<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'user_id' => User::factory(),
            'loaned_at' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'returned_at' => null,
            'status' => 'borrowed',
            'notes' => fake()->optional()->sentence(),
        ];
    }
}

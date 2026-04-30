<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'is_admin' => true,
        ]);

        $borrowers = User::factory(20)->create();
        $books = Book::factory(30)->create();

        foreach ($books as $book) {
            $activeLoanCount = fake()->numberBetween(0, min((int) $book->stock, 3));
            $returnedLoanCount = fake()->numberBetween(0, 5);

            for ($i = 0; $i < $activeLoanCount; $i++) {
                $loanedAt = Carbon::instance(fake()->dateTimeBetween('-10 days', 'now'));

                Loan::factory()->create([
                    'book_id' => $book->id,
                    'user_id' => $borrowers->random()->id,
                    'loaned_at' => $loanedAt->toDateString(),
                    'due_date' => $loanedAt->copy()->addDays(fake()->numberBetween(7, 14))->toDateString(),
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]);
            }

            for ($i = 0; $i < $returnedLoanCount; $i++) {
                $loanedAt = Carbon::instance(fake()->dateTimeBetween('-90 days', '-15 days'));
                $dueDate = $loanedAt->copy()->addDays(14);
                $returnedAt = Carbon::instance(fake()->dateTimeBetween($dueDate, 'now'));

                Loan::factory()->create([
                    'book_id' => $book->id,
                    'user_id' => $borrowers->random()->id,
                    'loaned_at' => $loanedAt->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'returned_at' => $returnedAt->toDateString(),
                    'status' => 'returned',
                ]);
            }

            $book->update([
                'borrowed_count' => $activeLoanCount,
            ]);
        }

        // Keep at least one active loan for admin account as example borrower data.
        $availableBook = $books->first(fn (Book $book) => $book->available_stock > 0) ?? $books->first();

        Loan::factory()->create([
            'book_id' => $availableBook->id,
            'user_id' => $admin->id,
            'loaned_at' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'returned_at' => null,
            'status' => 'borrowed',
        ]);

        $availableBook->increment('borrowed_count');
    }
}

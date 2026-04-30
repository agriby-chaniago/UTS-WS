<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LibraryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_books_api_supports_full_crud(): void
    {
        $createResponse = $this->postJson('/api/books', [
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'isbn' => '9786022911029',
            'category' => 'Fiksi',
            'description' => 'Novel inspiratif tentang pendidikan.',
            'published_year' => 2005,
            'stock' => 3,
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Laskar Pelangi')
            ->assertJsonPath('data.available_stock', 3);

        $bookId = (int) $createResponse->json('data.id');

        $this->getJson("/api/books/{$bookId}")
            ->assertOk()
            ->assertJsonPath('data.author', 'Andrea Hirata');

        $this->putJson("/api/books/{$bookId}", [
            'title' => 'Laskar Pelangi Edisi Baru',
            'stock' => 4,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Laskar Pelangi Edisi Baru')
            ->assertJsonPath('data.stock', 4);

        $this->deleteJson("/api/books/{$bookId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('books', ['id' => $bookId]);
    }

    public function test_public_loans_api_tracks_book_stock(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create([
            'stock' => 2,
            'borrowed_count' => 0,
        ]);

        $createResponse = $this->postJson('/api/loans', [
            'book_id' => $book->id,
            'user_id' => $user->id,
            'loaned_at' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'notes' => 'Dipinjam untuk tugas kuliah.',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.book.available_stock', 1)
            ->assertJsonPath('data.user.id', $user->id);

        $loanId = (int) $createResponse->json('data.id');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'borrowed_count' => 1,
        ]);

        $this->getJson("/api/loans/{$loanId}")
            ->assertOk()
            ->assertJsonPath('data.book.title', $book->title);

        $this->putJson("/api/loans/{$loanId}", [
            'status' => 'returned',
            'returned_at' => now()->toDateString(),
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'returned')
            ->assertJsonPath('data.book.available_stock', 2);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'borrowed_count' => 0,
        ]);

        $this->deleteJson("/api/loans/{$loanId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('loans', ['id' => $loanId]);
    }

    public function test_public_users_api_supports_full_crud(): void
    {
        $createResponse = $this->postJson('/api/users', [
            'name' => 'Sinta Rahma',
            'email' => 'sinta@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'sinta@example.com');

        $userId = (int) $createResponse->json('data.id');

        $this->getJson("/api/users/{$userId}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Sinta Rahma');

        $this->putJson("/api/users/{$userId}", [
            'name' => 'Sinta Rahmawati',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Sinta Rahmawati');

        $this->deleteJson("/api/users/{$userId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_library_chat_api_uses_groq_and_returns_reply(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::response([
                'model' => 'llama-3.1-8b-instant',
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Cobalah membaca buku pengantar pemrograman untuk pemula.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->postJson('/api/library/chat', [
            'prompt' => 'Buku apa yang cocok untuk belajar pemrograman?',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.reply', 'Cobalah membaca buku pengantar pemrograman untuk pemula.');
    }
}

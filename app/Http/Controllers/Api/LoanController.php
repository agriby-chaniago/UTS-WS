<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Loan::with(['book', 'user'])->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'loaned_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loaned_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $loan = DB::transaction(function () use ($validated): Loan {
            $book = Book::query()->lockForUpdate()->findOrFail($validated['book_id']);

            if ($book->available_stock < 1) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Stok buku sedang habis.',
                ], 422));
            }

            $book->increment('borrowed_count');

            return Loan::create([
                'book_id' => $validated['book_id'],
                'user_id' => $validated['user_id'],
                'loaned_at' => $validated['loaned_at'],
                'due_date' => $validated['due_date'],
                'returned_at' => null,
                'status' => 'borrowed',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dibuat.',
            'data' => $loan->load(['book', 'user']),
        ], 201);
    }

    public function show(Loan $loan): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $loan->load(['book', 'user']),
        ]);
    }

    public function update(Request $request, Loan $loan): JsonResponse
    {
        $validated = $request->validate([
            'due_date' => ['sometimes', 'required', 'date'],
            'returned_at' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', 'required', 'string', 'in:borrowed,returned,lost'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ]);

        $wasBorrowed = $loan->status === 'borrowed';
        $willBeReturned = array_key_exists('status', $validated) && $validated['status'] === 'returned' && $loan->status !== 'returned';
        $willBeBorrowedAgain = array_key_exists('status', $validated) && $validated['status'] === 'borrowed' && $loan->status === 'returned';

        DB::transaction(function () use ($loan, $validated, $wasBorrowed, $willBeReturned, $willBeBorrowedAgain): void {
            $book = Book::query()->lockForUpdate()->findOrFail($loan->book_id);

            $loan->fill($validated);

            if ($willBeReturned) {
                $loan->returned_at ??= now()->toDateString();
                $book->decrement('borrowed_count');
            }

            if ($willBeBorrowedAgain) {
                if ($book->available_stock < 1) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Stok buku sedang habis.',
                    ], 422));
                }

                $loan->returned_at = null;
                $book->increment('borrowed_count');
            }

            if (! $willBeReturned && ! $willBeBorrowedAgain && $wasBorrowed && array_key_exists('status', $validated) && $validated['status'] !== 'borrowed') {
                $loan->returned_at ??= now()->toDateString();
                $book->decrement('borrowed_count');
            }

            $loan->save();
        });

        return response()->json([
            'success' => true,
            'message' => 'Data peminjaman berhasil diperbarui.',
            'data' => $loan->refresh()->load(['book', 'user']),
        ]);
    }

    public function destroy(Loan $loan): JsonResponse
    {
        DB::transaction(function () use ($loan): void {
            $book = Book::query()->lockForUpdate()->find($loan->book_id);

            if ($book !== null && $loan->status === 'borrowed') {
                $book->decrement('borrowed_count');
            }

            $loan->delete();
        });

        return response()->json(null, 204);
    }
}

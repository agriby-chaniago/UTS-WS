<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Book::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', Rule::unique('books', 'isbn')],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:' . ((int) date('Y') + 1)],
            'stock' => ['required', 'integer', 'min:1'],
        ]);

        $book = Book::create([
            ...$validated,
            'borrowed_count' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan.',
            'data' => $book->refresh(),
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $book,
        ]);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'author' => ['sometimes', 'required', 'string', 'max:255'],
            'isbn' => ['sometimes', 'nullable', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'category' => ['sometimes', 'nullable', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string'],
            'published_year' => ['sometimes', 'nullable', 'integer', 'min:1000', 'max:' . ((int) date('Y') + 1)],
            'stock' => ['sometimes', 'required', 'integer', 'min:' . $book->borrowed_count],
        ]);

        if (array_key_exists('stock', $validated) && $validated['stock'] < $book->borrowed_count) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak boleh lebih kecil dari jumlah peminjaman aktif.',
            ], 422);
        }

        $book->fill($validated);

        if (array_key_exists('stock', $validated)) {
            $book->borrowed_count = min($book->borrowed_count, $book->stock);
        }

        $book->save();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui.',
            'data' => $book->refresh(),
        ]);
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json(null, 204);
    }
}

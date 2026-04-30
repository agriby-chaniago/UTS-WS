<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CollectionsController extends Controller
{
    /**
     * Display a listing of books with optional search and pagination.
     */
    public function index(Request $request)
    {
        $query = Book::query();
        $searchQuery = $request->query('q');

        if ($searchQuery) {
            $query->where(function ($bookQuery) use ($searchQuery): void {
                $bookQuery->where('title', 'like', "%{$searchQuery}%")
                    ->orWhere('author', 'like', "%{$searchQuery}%");
            });
        }

        $books = $query->latest()->paginate(15);

        return view('collections.index', [
            'books' => $books,
            'searchQuery' => $searchQuery,
        ]);
    }

    /**
     * Show the form for creating a new book collection.
     */
    public function create()
    {
        return view('collections.create');
    }

    /**
     * Store a newly created book collection.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => ['nullable', 'string', 'max:50', Rule::unique('books', 'isbn')],
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:' . ((int) date('Y') + 1),
            'stock' => 'required|integer|min:0',
        ]);

        Book::create([
            ...$validated,
            'borrowed_count' => 0,
        ]);

        return redirect()->route('books.index')->with('success', 'Koleksi berhasil disimpan');
    }

    /**
     * Display a specific book collection.
     */
    public function show(Book $book)
    {
        return view('collections.show', [
            'book' => $book,
        ]);
    }

    public function edit(Book $book)
    {
        return view('collections.edit', [
            'book' => $book,
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:' . ((int) date('Y') + 1)],
            'stock' => ['required', 'integer', 'min:' . $book->borrowed_count],
        ]);

        if ($validated['stock'] < $book->borrowed_count) {
            return back()->withInput()->with('error', 'Stok tidak boleh lebih kecil dari jumlah peminjaman aktif.');
        }

        $book->fill($validated)->save();

        return redirect()->route('books.show', $book)->with('success', 'Koleksi berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowed_count > 0) {
            return redirect()->route('books.index')->with('error', 'Koleksi masih memiliki peminjaman aktif.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Koleksi berhasil dihapus.');
    }
}

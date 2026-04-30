<?php

namespace App\Http\Controllers\Admin;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanManagementController extends AdminController
{
    public function index(Request $request)
    {
        $searchQuery = $request->query('q');

        $loans = Loan::query()
            ->with(['book', 'user'])
            ->when($searchQuery, function ($query) use ($searchQuery): void {
                $query->whereHas('book', function ($bookQuery) use ($searchQuery): void {
                    $bookQuery->where('title', 'like', "%{$searchQuery}%");
                })->orWhereHas('user', function ($userQuery) use ($searchQuery): void {
                    $userQuery->where('name', 'like', "%{$searchQuery}%")
                        ->orWhere('email', 'like', "%{$searchQuery}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans.index', [
            'loans' => $loans,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function create()
    {
        return view('admin.loans.create', [
            'books' => Book::query()->orderBy('title')->get(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'loaned_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loaned_at'],
            'returned_at' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:borrowed,returned,lost'],
            'notes' => ['nullable', 'string'],
        ]);

        $loan = DB::transaction(function () use ($validated): Loan {
            $book = Book::query()->lockForUpdate()->findOrFail($validated['book_id']);

            if ($validated['status'] === 'borrowed' && $book->available_stock < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku sedang habis.',
                ]);
            }

            if ($validated['status'] === 'borrowed') {
                $book->increment('borrowed_count');
            }

            return Loan::create($validated);
        });

        return redirect()->route('admin.loans.show', $loan)->with('success', 'Peminjaman berhasil dibuat.');
    }

    public function show(Loan $loan)
    {
        return view('admin.loans.show', [
            'loan' => $loan->load(['book', 'user']),
        ]);
    }

    public function edit(Loan $loan)
    {
        return view('admin.loans.edit', [
            'loan' => $loan,
            'books' => Book::query()->orderBy('title')->get(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'loaned_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loaned_at'],
            'returned_at' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:borrowed,returned,lost'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($loan, $validated): void {
            $originalBook = Book::query()->lockForUpdate()->findOrFail($loan->book_id);
            $newBook = Book::query()->lockForUpdate()->findOrFail($validated['book_id']);

            if ($loan->status === 'borrowed') {
                $originalBook->decrement('borrowed_count');
            }

            if ($validated['status'] === 'borrowed') {
                if ($newBook->available_stock < 1) {
                    throw ValidationException::withMessages([
                        'book_id' => 'Stok buku sedang habis.',
                    ]);
                }

                $newBook->increment('borrowed_count');
            }

            $loan->fill($validated)->save();
        });

        return redirect()->route('admin.loans.show', $loan)->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan)
    {
        DB::transaction(function () use ($loan): void {
            $book = Book::query()->lockForUpdate()->find($loan->book_id);

            if ($book !== null && $loan->status === 'borrowed') {
                $book->decrement('borrowed_count');
            }

            $loan->delete();
        });

        return redirect()->route('admin.loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }
}

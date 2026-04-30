<?php

namespace App\Http\Controllers\Admin;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends AdminController
{
    public function index(Request $request)
    {
        $searchQuery = $request->query('q');

        $users = User::query()
            ->when($searchQuery, function ($query) use ($searchQuery): void {
                $query->where(function ($userQuery) use ($searchQuery): void {
                    $userQuery->where('name', 'like', "%{$searchQuery}%")
                        ->orWhere('email', 'like', "%{$searchQuery}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.show', $user)->with('success', 'Peminjam berhasil dibuat.');
    }

    public function show(User $user)
    {
        return view('admin.users.show', [
            'user' => $user->load('loans.book'),
        ]);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.users.show', $user)->with('success', 'Peminjam berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $loans = $user->loans()->with('book')->get();

        foreach ($loans as $loan) {
            if ($loan->status === 'borrowed' && $loan->book !== null) {
                $loan->book->decrement('borrowed_count');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Peminjam berhasil dihapus.');
    }
}

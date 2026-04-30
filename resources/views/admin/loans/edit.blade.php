<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <x-card>
                <div class="mb-6">
                    <p class="text-sm font-medium text-primary">Peminjaman</p>
                    <p class="mt-1 text-lg font-semibold text-text">Ubah data peminjaman</p>
                </div>

                <form method="POST" action="{{ route('admin.loans.update', $loan) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Buku</label>
                            <select name="book_id" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}" @selected(old('book_id', $loan->book_id) == $book->id)>{{ $book->title }} (sisa {{ $book->available_stock }})</option>
                                @endforeach
                            </select>
                            @error('book_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Peminjam</label>
                            <select name="user_id" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id', $loan->user_id) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <x-input name="loaned_at" type="date" label="Tanggal Pinjam" :value="old('loaned_at', optional($loan->loaned_at)->format('Y-m-d'))" required />
                        <x-input name="due_date" type="date" label="Jatuh Tempo" :value="old('due_date', optional($loan->due_date)->format('Y-m-d'))" required />
                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Status</label>
                            <select name="status" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                <option value="borrowed" @selected(old('status', $loan->status) === 'borrowed')>Borrowed</option>
                                <option value="returned" @selected(old('status', $loan->status) === 'returned')>Returned</option>
                                <option value="lost" @selected(old('status', $loan->status) === 'lost')>Lost</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-text">Tanggal Kembali</label>
                        <input type="date" name="returned_at" value="{{ old('returned_at', optional($loan->returned_at)->format('Y-m-d')) }}" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent" />
                        @error('returned_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-text">Catatan</label>
                        <textarea name="notes" rows="4" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('notes', $loan->notes) }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.loans.show', $loan) }}" class="text-sm font-semibold text-text/70 hover:text-text">Batal</a>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

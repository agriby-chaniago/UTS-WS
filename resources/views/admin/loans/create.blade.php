<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <x-card>
                <div class="mb-6">
                    <p class="text-sm font-medium text-primary">Peminjaman</p>
                    <p class="mt-1 text-lg font-semibold text-text">Tambah peminjaman baru</p>
                </div>

                <form method="POST" action="{{ route('admin.loans.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Buku</label>
                            <select name="book_id" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                <option value="">Pilih buku</option>
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>{{ $book->title }} (sisa {{ $book->available_stock }})</option>
                                @endforeach
                            </select>
                            @error('book_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Peminjam</label>
                            <select name="user_id" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                <option value="">Pilih peminjam</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <x-input name="loaned_at" type="date" label="Tanggal Pinjam" :value="old('loaned_at')" required />
                        <x-input name="due_date" type="date" label="Jatuh Tempo" :value="old('due_date')" required />
                        <div>
                            <label class="mb-1 block text-sm font-medium text-text">Status</label>
                            <select name="status" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                                <option value="borrowed" @selected(old('status', 'borrowed') === 'borrowed')>Borrowed</option>
                                <option value="returned" @selected(old('status') === 'returned')>Returned</option>
                                <option value="lost" @selected(old('status') === 'lost')>Lost</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-text">Tanggal Kembali</label>
                        <input type="date" name="returned_at" value="{{ old('returned_at') }}" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent" />
                        @error('returned_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-text">Catatan</label>
                        <textarea name="notes" rows="4" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.loans.index') }}" class="text-sm font-semibold text-text/70 hover:text-text">Batal</a>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

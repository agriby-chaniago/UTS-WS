<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-6 lg:px-8">
            <x-card>
                <form action="{{ route('books.update', $book) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input
                            name="title"
                            label="Judul"
                            placeholder="Masukkan judul buku"
                            :value="old('title', $book->title)"
                            required
                        />
                        <x-input
                            name="author"
                            label="Pengarang"
                            placeholder="Nama pengarang"
                            :value="old('author', $book->author)"
                            required
                        />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input
                            name="isbn"
                            label="ISBN"
                            placeholder="ISBN (opsional)"
                            :value="old('isbn', $book->isbn)"
                        />
                        <x-input
                            name="published_year"
                            label="Tahun Terbit"
                            type="number"
                            min="1000"
                            :max="date('Y') + 1"
                            placeholder="2024"
                            :value="old('published_year', $book->published_year)"
                        />
                    </div>

                    <x-input
                        name="category"
                        label="Kategori"
                        placeholder="Misal: Fiksi, Non-fiksi, Referensi"
                        :value="old('category', $book->category)"
                    />

                    <x-input
                        name="stock"
                        label="Stok"
                        type="number"
                        min="{{ $book->borrowed_count }}"
                        placeholder="Jumlah buku tersedia"
                        :value="old('stock', $book->stock)"
                        required
                    />

                    <div>
                        <label class="block text-sm font-medium text-text mb-2">Deskripsi</label>
                        <textarea
                            name="description"
                            placeholder="Deskripsi singkat tentang buku"
                            class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none"
                            rows="4"
                        >{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface">
                        <a href="{{ route('books.show', $book) }}" class="px-4 py-2 text-text/70 hover:text-text transition-colors">
                            Batal
                        </a>
                        <x-button variant="primary" type="submit">Simpan Perubahan</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

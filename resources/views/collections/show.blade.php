<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-end gap-3">
                <a href="{{ route('books.edit', $book) }}" class="text-sm font-semibold text-text">Ubah</a>
                <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Book Details -->
                <div class="md:col-span-2">
                    <x-card>
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <h3 class="text-sm font-medium text-text/70 mb-1">Pengarang</h3>
                                    <p class="text-text">{{ $book->author }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-text/70 mb-1">Tahun Terbit</h3>
                                    <p class="text-text">{{ $book->published_year }}</p>
                                </div>
                            </div>

                            @if ($book->isbn)
                                <div>
                                    <h3 class="text-sm font-medium text-text/70 mb-1">ISBN</h3>
                                    <p class="text-text">{{ $book->isbn }}</p>
                                </div>
                            @endif

                            @if ($book->category)
                                <div>
                                    <h3 class="text-sm font-medium text-text/70 mb-1">Kategori</h3>
                                    <span class="inline-block px-3 py-1 bg-surface text-text text-sm rounded-md">
                                        {{ $book->category }}
                                    </span>
                                </div>
                            @endif

                            @if ($book->description)
                                <div>
                                    <h3 class="text-sm font-medium text-text/70 mb-2">Deskripsi</h3>
                                    <p class="text-text/80 leading-relaxed">{{ $book->description }}</p>
                                </div>
                            @endif

                            <div class="pt-4 border-t border-surface">
                                <a href="{{ route('books.index') }}" class="text-sm text-primary hover:text-primary/80">
                                    ← Kembali ke Koleksi
                                </a>
                            </div>
                        </div>
                    </x-card>
                </div>

                <!-- Sidebar: Stock & Status -->
                <div class="md:col-span-1">
                    <x-card>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-text/70 mb-1">Stok Tersedia</p>
                                <p class="text-3xl font-bold text-primary">{{ $book->available_stock }}</p>
                                <p class="text-xs text-text/60 mt-1">dari {{ $book->stock }} total</p>
                            </div>

                            <div class="pt-4 border-t border-surface">
                                <p class="text-sm text-text/70 mb-2">Status</p>
                                @if ($book->available_stock > 0)
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-md">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded-md">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </div>

                            @if ($book->borrowed_count > 0)
                                <div class="pt-4 border-t border-surface">
                                    <p class="text-sm text-text/70">
                                        <span class="font-medium">{{ $book->borrowed_count }}</span> peminjaman
                                    </p>
                                </div>
                            @endif
                        </div>
                    </x-card>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

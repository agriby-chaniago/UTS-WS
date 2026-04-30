@php use App\Models\Book; @endphp

<x-app-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 md:px-6 lg:px-8">
            <x-card class="mb-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Buku</p>
                        <p class="mt-1 text-lg font-semibold text-text">Kelola koleksi perpustakaan</p>
                        <p class="mt-2 text-sm text-text/70">Cari, tambah, ubah, dan hapus data buku dari sini.</p>
                    </div>

                    <a href="{{ route('books.create') }}">
                        <x-button type="button">+ Tambah Koleksi</x-button>
                    </a>
                </div>
            </x-card>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
                <form method="GET" action="{{ route('books.index') }}" class="w-full md:w-1/2">
                    <div class="flex gap-2">
                        <input
                            type="search"
                            name="q"
                            placeholder="Telusuri Koleksi…"
                            value="{{ $searchQuery }}"
                            class="flex-1 rounded-md border border-surface px-4 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none"
                        />
                        <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-md hover:bg-primary/90 transition-colors">
                            Cari
                        </button>
                    </div>
                </form>

                <div>
                </div>
            </div>

            @if($books->isEmpty())
                <x-empty-state
                    title="Belum ada koleksi"
                    message="{{ $searchQuery ? 'Tidak ada hasil untuk: ' . $searchQuery : 'Silakan tambahkan koleksi baru untuk memulai.' }}"
                    icon="book"
                />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($books as $book)
                        <x-card>
                            <div class="space-y-2">
                                <h3 class="text-lg font-semibold text-text line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-sm text-text/80">{{ $book->author }} • {{ $book->published_year }}</p>
                                <p class="text-sm text-text/70 line-clamp-3">{{ $book->description }}</p>
                                <div class="flex items-center justify-between mt-4 pt-4 border-t border-surface">
                                    <div class="text-sm text-text/70">
                                        <span class="font-medium">{{ $book->available_stock }}</span> tersedia
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('books.show', $book) }}" class="text-sm text-primary hover:text-primary/80 font-medium">
                                            Lihat →
                                        </a>
                                        <a href="{{ route('books.edit', $book) }}" class="text-sm text-text hover:text-text/80 font-medium">Ubah</a>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

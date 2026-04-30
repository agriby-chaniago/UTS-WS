@php use App\Models\Book; $books = Book::latest()->get(); @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-text leading-tight">Daftar Koleksi</h2>
        <p class="text-sm text-text/70">Telusuri koleksi buku kami yang tenang dan berpengetahuan.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <form class="w-full md:w-1/2">
                    <input type="search" placeholder="Telusuri Koleksi..." class="w-full rounded-md border border-surface px-4 py-2 text-sm focus:ring-2 focus:ring-accent" />
                </form>

                <div>
                    <a href="/collections/create" class="inline-block">
                        <x-button variant="primary">Tambah Koleksi</x-button>
                    </a>
                </div>
            </div>

            @if($books->isEmpty())
                <div class="text-center text-gray-500 py-12">Belum ada koleksi yang tersedia.</div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <x-card class="">
                            <div class="space-y-2">
                                <h3 class="text-lg font-semibold text-text">{{ $book->title }}</h3>
                                <p class="text-sm text-text/80">{{ $book->author }} • {{ $book->published_year }}</p>
                                <p class="text-sm text-text/70 mt-2">{{ \Illuminate\Support\Str::limit($book->description, 120) }}</p>
                                <div class="flex items-center justify-between mt-3">
                                    <div class="text-sm text-text/70">Stok: {{ $book->available_stock }}</div>
                                    <a href="#" class="text-sm text-primary">Lihat</a>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

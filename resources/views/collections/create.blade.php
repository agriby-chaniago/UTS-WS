<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-text leading-tight">Tambah Koleksi</h2>
        <p class="text-sm text-text/70">Tambahkan buku baru ke koleksi kami.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-6 lg:px-8">
            <x-card>
                <form action="/api/books" method="POST" class="space-y-4">
                    @csrf
                    <x-input name="title" label="Judul" placeholder="Masukkan judul buku" />
                    <x-input name="author" label="Pengarang" placeholder="Nama pengarang" />
                    <x-input name="isbn" label="ISBN" placeholder="ISBN (opsional)" />
                    <x-input name="published_year" label="Tahun Terbit" placeholder="2020" />
                    <div>
                        <label class="block text-sm font-medium text-text mb-1">Deskripsi</label>
                        <textarea name="description" class="w-full rounded-md border border-surface px-3 py-2 text-sm focus:ring-2 focus:ring-accent" rows="4"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="/collections" class="text-sm text-text">Batal</a>
                        <x-button variant="primary" type="submit">Simpan Koleksi</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-2xl border border-surface bg-white p-5 shadow-sm">
                <h1 class="text-xl font-semibold text-text">Asisten Perpustakaan</h1>
                <p class="mt-1 text-sm text-text/70">Tanyakan tentang koleksi, peminjaman, atau minta rekomendasi bacaan.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <aside class="lg:col-span-4 space-y-4">
                    <div class="rounded-2xl border border-surface bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-primary">Groq AI</p>
                        <h3 class="mt-1 text-lg font-semibold text-text">Teman Tanya Jawab Perpustakaan</h3>
                        <p class="mt-2 text-sm text-text/70">Gunakan chat untuk menemukan buku, meminta ringkasan, atau menyiapkan rekomendasi baca.</p>
                    </div>

                    <div class="rounded-2xl border border-surface bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-text">Contoh pertanyaan</p>
                        <ul class="mt-3 space-y-2 text-sm text-text/75">
                            <li>"Rekomendasikan 3 buku teknologi untuk pemula"</li>
                            <li>"Ringkas isi buku Clean Code"</li>
                            <li>"Buku mana yang sering dipinjam?"</li>
                        </ul>
                    </div>
                </aside>

                <section class="lg:col-span-8 rounded-2xl border border-surface bg-white p-4 sm:p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-primary">Sesi Chat</p>
                            <p class="text-sm text-text/70">Percakapan disimpan selama halaman aktif.</p>
                        </div>
                        <a href="{{ route('books.index') }}" class="text-sm font-semibold text-primary hover:text-primary/80">
                            Lihat Buku
                        </a>
                    </div>

                    <livewire:chat-panel />
                </section>
            </div>
        </div>
    </div>
</x-app-layout>

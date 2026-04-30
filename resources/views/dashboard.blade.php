<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Removed x-welcome to avoid duplicate cards overlapping the dashboard layout --}}

            <section class="rounded-2xl border border-surface bg-white p-5 sm:p-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Ringkasan</p>
                        <h1 class="mt-1 text-2xl font-semibold text-text">Dashboard Perpustakaan</h1>
                        <p class="mt-2 text-sm text-text/70">Akses cepat ke pengelolaan buku, peminjaman, peminjam, dan asisten AI.</p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('books.index') }}" class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary/90">
                            Kelola Buku
                        </a>
                        <a href="{{ route('chat') }}" class="inline-flex items-center rounded-md border border-surface bg-white px-4 py-2 text-sm font-semibold text-text transition hover:bg-background">
                            Buka Chat AI
                        </a>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                <x-card class="h-full">
                    <p class="text-sm text-text/60">Buku</p>
                    <p class="mt-2 text-lg font-semibold text-text">Kelola koleksi</p>
                    <p class="mt-2 text-sm text-text/70">Tambah, cari, ubah, dan hapus data buku dari katalog.</p>
                    <a href="{{ route('books.index') }}" class="mt-4 inline-flex text-sm font-semibold text-primary">Buka buku →</a>
                </x-card>

                <x-card class="h-full">
                    <p class="text-sm text-text/60">Asisten</p>
                    <p class="mt-2 text-lg font-semibold text-text">Tanya AI</p>
                    <p class="mt-2 text-sm text-text/70">Minta ringkasan, rekomendasi bacaan, atau bantuan penelusuran koleksi.</p>
                    <a href="{{ route('chat') }}" class="mt-4 inline-flex text-sm font-semibold text-primary">Buka chat →</a>
                </x-card>

                <x-card class="h-full">
                    <p class="text-sm text-text/60">Akun</p>
                    <p class="mt-2 text-lg font-semibold text-text">Profil pengguna</p>
                    <p class="mt-2 text-sm text-text/70">Perbarui data akun, foto profil, dan pengaturan keamanan.</p>
                    <a href="{{ route('profile.show') }}" class="mt-4 inline-flex text-sm font-semibold text-primary">Buka profil →</a>
                </x-card>
            </div>

            @if (auth()->user()?->is_admin)
                <section class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-primary">Admin</p>
                        <h2 class="text-xl font-semibold text-text">Manajemen Operasional</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <x-card>
                            <p class="text-sm text-text/60">Peminjaman</p>
                            <p class="mt-2 text-lg font-semibold text-text">Kelola transaksi pinjam</p>
                            <p class="mt-2 text-sm text-text/70">Buat, ubah, dan hapus data peminjaman aktif maupun selesai.</p>
                            <a href="{{ route('admin.loans.index') }}" class="mt-4 inline-flex text-sm font-semibold text-primary">Buka peminjaman →</a>
                        </x-card>

                        <x-card>
                            <p class="text-sm text-text/60">Peminjam</p>
                            <p class="mt-2 text-lg font-semibold text-text">Kelola pengguna perpustakaan</p>
                            <p class="mt-2 text-sm text-text/70">Atur data peminjam dan hak admin dari satu halaman.</p>
                            <a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex text-sm font-semibold text-primary">Buka peminjam →</a>
                        </x-card>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>

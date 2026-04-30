<div class="overflow-hidden rounded-3xl border border-surface bg-white shadow-sm">
    <div class="bg-[radial-gradient(circle_at_top_left,_rgba(161,188,152,0.28),_transparent_34%),linear-gradient(135deg,_#ffffff,_#f1f3e0)] p-6 lg:p-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div class="space-y-3">
                <p class="text-sm font-medium text-primary">ElderGrove</p>
                <p class="max-w-2xl text-lg md:text-xl font-semibold text-text leading-tight">
                    Ruang kerja perpustakaan yang tenang dan langsung ke tugas utama.
                </p>
                <p class="max-w-2xl text-sm md:text-base text-text/70 leading-relaxed">
                    Kelola buku, peminjaman, dan peminjam tanpa tampilan starter Laravel yang berisik.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('books.index') }}" class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary/90">
                    Lihat Koleksi
                </a>
                <a href="{{ route('chat') }}" class="inline-flex items-center rounded-md border border-surface bg-white px-4 py-2 text-sm font-semibold text-text transition hover:bg-background">
                    Buka Chat AI
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 p-6 lg:p-8 pt-0">
        <div class="rounded-lg border border-surface bg-white p-5 shadow-sm">
            <p class="text-sm text-text/60">Koleksi</p>
            <p class="mt-2 text-sm font-semibold text-text">Pengelolaan buku</p>
            <p class="mt-2 text-sm text-text/70">Tambah, cari, dan lihat detail buku dengan alur yang rapi.</p>
        </div>

        <div class="rounded-lg border border-surface bg-white p-5 shadow-sm">
            <p class="text-sm text-text/60">Peminjaman</p>
            <p class="mt-2 text-sm font-semibold text-text">Pengelolaan pinjaman</p>
            <p class="mt-2 text-sm text-text/70">Data buku dan status pinjam tersedia lewat API REST.</p>
        </div>

        <div class="rounded-lg border border-surface bg-white p-5 shadow-sm">
            <p class="text-sm text-text/60">Peminjam</p>
            <p class="mt-2 text-sm font-semibold text-text">Pengelolaan pengguna</p>
            <p class="mt-2 text-sm text-text/70">Kelola data peminjam dan akun pengguna secara terpusat.</p>
        </div>
    </div>

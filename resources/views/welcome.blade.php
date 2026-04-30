<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'ElderGrove') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-background text-text antialiased">
        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-[radial-gradient(circle_at_top,_rgba(161,188,152,0.36),_transparent_55%)]"></div>
            <div class="absolute left-[-6rem] top-24 -z-10 h-72 w-72 rounded-full bg-accent/20 blur-3xl"></div>
            <div class="absolute right-[-8rem] top-32 -z-10 h-80 w-80 rounded-full bg-primary/15 blur-3xl"></div>

            <header class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary text-white shadow-sm">
                        <span class="text-sm font-semibold">EG</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold tracking-wide text-primary">ElderGrove</p>
                        <p class="text-xs text-text/60">Perpustakaan, buku, pinjaman, peminjam</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-md border border-surface bg-white px-4 py-2 text-sm font-semibold text-text transition hover:bg-background">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md border border-surface bg-white px-4 py-2 text-sm font-semibold text-text transition hover:bg-background">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary/90">Daftar</a>
                        @endif
                    @endauth
                </div>
            </header>

            <main class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 pb-16 pt-10 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pt-14">
                <section class="space-y-8">
                    <div class="space-y-4">
                        <p class="inline-flex rounded-full border border-surface bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-text/70 shadow-sm">ElderGrove library system</p>
                        <p class="max-w-2xl text-4xl font-semibold leading-tight md:text-5xl">
                            Kelola buku, peminjaman, dan peminjam dalam satu alur yang rapi.
                        </p>
                        <p class="max-w-xl text-base leading-7 text-text/70">
                            Halaman ini sudah diganti dari starter Laravel. Ini pintu masuk ke sistem perpustakaan dengan CRUD API, chat Groq, dan dokumentasi Postman.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-md bg-text px-5 py-3 text-sm font-semibold text-white transition hover:bg-text/90">Masuk ke sistem</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-md border border-surface bg-white px-5 py-3 text-sm font-semibold text-text transition hover:bg-background">Buat akun</a>
                        @endif
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-surface bg-white p-4 shadow-sm">
                            <p class="text-sm text-text/60">CRUD</p>
                            <p class="mt-2 text-sm font-semibold text-text">Buku</p>
                            <p class="mt-2 text-sm text-text/70">Tambah, lihat, ubah, hapus.</p>
                        </div>
                        <div class="rounded-2xl border border-surface bg-white p-4 shadow-sm">
                            <p class="text-sm text-text/60">CRUD</p>
                            <p class="mt-2 text-sm font-semibold text-text">Peminjaman</p>
                            <p class="mt-2 text-sm text-text/70">Pantau status dan riwayat pinjam.</p>
                        </div>
                        <div class="rounded-2xl border border-surface bg-white p-4 shadow-sm">
                            <p class="text-sm text-text/60">CRUD</p>
                            <p class="mt-2 text-sm font-semibold text-text">Peminjam</p>
                            <p class="mt-2 text-sm text-text/70">Kelola akun dan data peminjam.</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-surface bg-white p-6 shadow-sm">
                    <div class="space-y-4">
                        <p class="text-sm font-medium text-primary">Ringkas</p>
                        <div class="space-y-3">
                            <div class="rounded-2xl bg-background p-4">
                                <p class="text-sm font-semibold text-text">API siap pakai</p>
                                <p class="mt-1 text-sm text-text/70">Resource books, loans, dan users tersedia sebagai REST API.</p>
                            </div>
                            <div class="rounded-2xl bg-background p-4">
                                <p class="text-sm font-semibold text-text">Groq AI</p>
                                <p class="mt-1 text-sm text-text/70">Chat bantuan untuk rekomendasi dan pertanyaan koleksi.</p>
                            </div>
                            <div class="rounded-2xl bg-background p-4">
                                <p class="text-sm font-semibold text-text">Postman</p>
                                <p class="mt-1 text-sm text-text/70">Dokumentasi endpoint sudah disediakan untuk pengujian.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ElderGrove — Di Antara Akar dan Halaman</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="antialiased bg-background">
        <x-banner />

        <header class="border-b border-surface bg-white/60">
            <div class="max-w-6xl mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="/" class="text-xl font-semibold text-primary">ElderGrove</a>
                    <p class="text-sm text-text/80">Di Antara Akar dan Halaman</p>
                </div>

                <form action="{{ route('api.groq.chat') }}" method="POST" class="hidden md:block w-1/2">
                    @csrf
                    <div class="relative">
                        <input name="q" type="search" placeholder="Telusuri Koleksi..." class="w-full rounded-md border border-surface px-4 py-2 text-sm focus:ring-2 focus:ring-accent" />
                    </div>
                </form>

                <nav class="hidden sm:flex items-center gap-4 text-sm">
                    <a href="/" class="text-text hover:text-primary">Beranda</a>
                    <a href="/collections" class="text-text hover:text-primary">Koleksi</a>
                    <a href="/categories" class="text-text hover:text-primary">Kategori</a>
                    <a href="#" class="text-text hover:text-primary">Favorit</a>
                    <a href="#" class="text-text hover:text-primary">Riwayat</a>
                    <a href="/users" class="text-text hover:text-primary">Pengguna</a>
                </nav>
            </div>
        </header>

        <div class="min-h-screen">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>

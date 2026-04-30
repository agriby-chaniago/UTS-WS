<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-text leading-tight">Asisten Perpustakaan</h2>
        <p class="text-sm text-text/70">Tanyakan tentang koleksi, peminjaman, atau minta rekomendasi bacaan.</p>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">
                <div class="">
                    <livewire:chat-panel />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

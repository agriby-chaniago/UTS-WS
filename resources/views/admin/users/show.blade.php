<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Peminjam</p>
                        <p class="mt-1 text-lg font-semibold text-text">Detail pengguna</p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-sm font-semibold text-text">Ubah</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                </div>
            </x-card>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-card>
                    <p class="text-sm text-text/60">Nama</p>
                    <p class="mt-2 text-lg font-semibold text-text">{{ $user->name }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-text/60">Email</p>
                    <p class="mt-2 text-lg font-semibold text-text">{{ $user->email }}</p>
                </x-card>
            </div>

            <x-card>
                <p class="text-sm font-medium text-primary">Riwayat pinjam</p>
                <div class="mt-4 space-y-3">
                    @forelse ($user->loans as $loan)
                        <div class="rounded-2xl bg-background p-4">
                            <p class="text-sm font-semibold text-text">{{ $loan->book?->title }}</p>
                            <p class="mt-1 text-sm text-text/70">Status: {{ ucfirst($loan->status) }} | {{ $loan->loaned_at?->format('d M Y') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-text/60">Belum ada riwayat pinjam.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>

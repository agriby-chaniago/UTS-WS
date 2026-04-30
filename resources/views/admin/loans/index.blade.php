<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Peminjaman</p>
                        <p class="mt-1 text-lg font-semibold text-text">Kelola transaksi pinjam</p>
                        <p class="mt-2 text-sm text-text/70">Buat, ubah, dan hapus catatan peminjaman dari satu tempat.</p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.loans.create') }}">
                            <x-button type="button">+ Tambah Peminjaman</x-button>
                        </a>
                    </div>
                </div>
            </x-card>

            <x-card>
                <form method="GET" action="{{ route('admin.loans.index') }}" class="flex gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari buku atau peminjam"
                        class="w-full rounded-md border border-surface px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent"
                    />
                    <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white">Cari</button>
                </form>
            </x-card>

            <x-card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-surface text-sm">
                        <thead>
                            <tr class="text-left text-text/60">
                                <th class="py-3 pr-4">Buku</th>
                                <th class="py-3 pr-4">Peminjam</th>
                                <th class="py-3 pr-4">Tanggal</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3 pr-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface">
                            @forelse ($loans as $loan)
                                <tr>
                                    <td class="py-4 pr-4">
                                        <p class="font-semibold text-text">{{ $loan->book?->title }}</p>
                                        <p class="text-text/60">{{ $loan->book?->author }}</p>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <p class="font-semibold text-text">{{ $loan->user?->name }}</p>
                                        <p class="text-text/60">{{ $loan->user?->email }}</p>
                                    </td>
                                    <td class="py-4 pr-4 text-text/70">
                                        <p>Pinjam: {{ $loan->loaned_at?->format('d M Y') }}</p>
                                        <p>Jatuh tempo: {{ $loan->due_date?->format('d M Y') }}</p>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <span class="inline-flex rounded-full bg-background px-3 py-1 text-xs font-semibold text-text">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.loans.show', $loan) }}" class="text-sm font-semibold text-primary">Lihat</a>
                                            <a href="{{ route('admin.loans.edit', $loan) }}" class="text-sm font-semibold text-text">Ubah</a>
                                            <form method="POST" action="{{ route('admin.loans.destroy', $loan) }}" onsubmit="return confirm('Hapus data peminjaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-text/60">Belum ada data peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $loans->links() }}
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>

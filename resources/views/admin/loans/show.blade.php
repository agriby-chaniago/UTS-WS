<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Peminjaman</p>
                        <p class="mt-1 text-lg font-semibold text-text">Detail transaksi</p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.loans.edit', $loan) }}" class="text-sm font-semibold text-text">Ubah</a>
                        <form method="POST" action="{{ route('admin.loans.destroy', $loan) }}" onsubmit="return confirm('Hapus data peminjaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                </div>
            </x-card>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-card>
                    <p class="text-sm text-text/60">Buku</p>
                    <p class="mt-2 text-lg font-semibold text-text">{{ $loan->book?->title }}</p>
                    <p class="mt-2 text-sm text-text/70">{{ $loan->book?->author }}</p>
                </x-card>

                <x-card>
                    <p class="text-sm text-text/60">Peminjam</p>
                    <p class="mt-2 text-lg font-semibold text-text">{{ $loan->user?->name }}</p>
                    <p class="mt-2 text-sm text-text/70">{{ $loan->user?->email }}</p>
                </x-card>
            </div>

            <x-card>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 text-sm">
                    <div>
                        <p class="text-text/60">Tanggal pinjam</p>
                        <p class="mt-1 font-semibold text-text">{{ $loan->loaned_at?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-text/60">Jatuh tempo</p>
                        <p class="mt-1 font-semibold text-text">{{ $loan->due_date?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-text/60">Tanggal kembali</p>
                        <p class="mt-1 font-semibold text-text">{{ $loan->returned_at?->format('d M Y') ?? '-' }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <p class="text-sm text-text/60">Status</p>
                    <p class="mt-1 inline-flex rounded-full bg-background px-3 py-1 text-xs font-semibold text-text">{{ ucfirst($loan->status) }}</p>
                </div>

                @if ($loan->notes)
                    <div class="mt-6">
                        <p class="text-sm text-text/60">Catatan</p>
                        <p class="mt-1 text-sm text-text/70 whitespace-pre-line">{{ $loan->notes }}</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-app-layout>

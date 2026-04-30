<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-medium text-primary">Peminjam</p>
                        <p class="mt-1 text-lg font-semibold text-text">Kelola pengguna perpustakaan</p>
                        <p class="mt-2 text-sm text-text/70">Tambahkan akun baru, ubah data, dan kelola akses pengguna.</p>
                    </div>

                    <a href="{{ route('admin.users.create') }}">
                        <x-button type="button">+ Tambah Peminjam</x-button>
                    </a>
                </div>
            </x-card>

            <x-card>
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari nama atau email"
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
                                <th class="py-3 pr-4">Nama</th>
                                <th class="py-3 pr-4">Email</th>
                                <th class="py-3 pr-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="py-4 pr-4">
                                        <p class="font-semibold text-text">{{ $user->name }}</p>
                                    </td>
                                    <td class="py-4 pr-4 text-text/70">{{ $user->email }}</td>
                                    <td class="py-4 pr-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.users.show', $user) }}" class="text-sm font-semibold text-primary">Lihat</a>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="text-sm font-semibold text-text">Ubah</a>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-center text-text/60">Belum ada data peminjam.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-card>
                <div class="mb-6">
                    <p class="text-sm font-medium text-primary">Peminjam</p>
                    <p class="mt-1 text-lg font-semibold text-text">Ubah data pengguna</p>
                </div>

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <x-input name="name" label="Nama" :value="old('name', $user->name)" required />
                    <x-input name="email" type="email" label="Email" :value="old('email', $user->email)" required />
                    <x-input name="password" type="password" label="Password Baru" />
                    <x-input name="password_confirmation" type="password" label="Konfirmasi Password Baru" />

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-sm font-semibold text-text/70 hover:text-text">Batal</a>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>

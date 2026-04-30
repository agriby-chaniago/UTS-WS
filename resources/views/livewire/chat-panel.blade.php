<div class="space-y-4">
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900">Chat dengan GROQ AI</h3>
        <p class="text-sm text-gray-500">Endpoint API tetap tersedia di <span class="font-mono">/api/groq/chat</span>.</p>
    </div>

    @if ($errorMessage)
        <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="h-[420px] space-y-3 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-4">
        @foreach ($messages as $message)
            <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed {{ $message['role'] === 'user' ? 'bg-gray-900 text-white' : 'bg-white text-gray-800 border border-gray-200' }}">
                    {{ $message['content'] }}
                </div>
            </div>
        @endforeach

        @if ($isLoading)
            <div class="flex justify-start">
                <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-500">
                    AI sedang mengetik...
                </div>
            </div>
        @endif
    </div>

    <form wire:submit="sendMessage" class="space-y-2">
        <label for="prompt" class="block text-sm font-medium text-gray-700">Pesan Anda</label>
        <textarea
            id="prompt"
            wire:model="prompt"
            rows="3"
            maxlength="2000"
            placeholder="Ketik pertanyaan Anda..."
            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-gray-900 focus:ring-gray-900"
        ></textarea>
        @error('prompt')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="flex justify-end">
            <button
                type="submit"
                class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-black disabled:cursor-not-allowed disabled:opacity-50"
                wire:loading.attr="disabled"
                wire:target="sendMessage"
            >
                Kirim
            </button>
        </div>
    </form>
</div>

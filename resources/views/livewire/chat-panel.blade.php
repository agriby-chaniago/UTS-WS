<div class="space-y-4">
    <div class="rounded-xl border border-surface bg-background p-4">
        <h3 class="text-base font-semibold text-text">Chat dengan GROQ AI</h3>
        <p class="text-sm text-text/70">Endpoint API tetap tersedia di <span class="font-mono">/api/groq/chat</span>.</p>
    </div>

    @if ($errorMessage)
        <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="h-[460px] space-y-3 overflow-y-auto rounded-xl border border-surface bg-background p-4 sm:p-5">
        @if (empty($messages))
            <div class="rounded-xl border border-dashed border-surface bg-white p-4 text-sm text-text/70">
                Mulai percakapan dengan mengetik pertanyaan Anda di bawah.
            </div>
        @endif

        @foreach ($messages as $message)
            <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[88%] rounded-2xl px-4 py-3 text-sm leading-relaxed shadow-sm {{ $message['role'] === 'user' ? 'bg-text text-white' : 'bg-white text-text border border-surface' }}">
                    {{ $message['content'] }}
                </div>
            </div>
        @endforeach

        @if ($isLoading)
            <div class="flex justify-start">
                <div class="rounded-2xl border border-surface bg-white px-4 py-3 text-sm text-text/70">
                    AI sedang mengetik...
                </div>
            </div>
        @endif
    </div>

    <form wire:submit="sendMessage" class="space-y-2 border-t border-surface pt-4">
        <label for="prompt" class="block text-sm font-medium text-text">Pesan Anda</label>
        <textarea
            id="prompt"
            wire:model="prompt"
            rows="3"
            maxlength="2000"
            placeholder="Contoh: Tolong rekomendasikan 3 buku fiksi yang ringan dibaca"
            class="w-full rounded-xl border-surface text-sm shadow-sm focus:border-text focus:ring-text"
        ></textarea>
        @error('prompt')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="flex justify-end">
            <button
                type="submit"
                class="inline-flex items-center rounded-lg bg-text px-4 py-2 text-sm font-semibold text-white transition hover:bg-text/90 disabled:cursor-not-allowed disabled:opacity-50"
                wire:loading.attr="disabled"
                wire:target="sendMessage"
            >
                Kirim
            </button>
        </div>
    </form>
</div>

<div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10 bg-background">
    <div class="mb-6 text-center">
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md rounded-2xl border border-surface bg-white px-6 py-6 shadow-sm overflow-hidden">
        {{ $slot }}
    </div>
</div>

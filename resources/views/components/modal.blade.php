@props(['id' => 'modal', 'title' => null])

<div id="{{ $id }}" class="fixed inset-0 z-100 hidden flex items-center justify-center px-4" data-modal-root aria-hidden="true">
    <div class="fixed inset-0 bg-black/40" data-modal-backdrop></div>

    <div role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" class="bg-white rounded-lg max-w-xl w-full mx-auto p-6 z-50 shadow-lg">
        @if($title)
            <h3 id="{{ $id }}-title" class="text-lg font-semibold text-text">{{ $title }}</h3>
        @endif

        <div class="mt-4">
            {{ $slot }}
        </div>

        <div class="mt-6 flex justify-end">
            <button type="button" data-modal-close class="text-sm text-text">Tutup</button>
        </div>
    </div>
</div>

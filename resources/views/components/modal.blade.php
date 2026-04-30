@props(['id' => 'modal', 'title' => null])

<div id="{{ $id }}" class="fixed inset-0 z-100 flex items-center justify-center px-4" aria-hidden="true" style="display:none;">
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

@once
    @push('scripts')
    <script>
        (function(){
            function openModal(el){ el.style.display = 'flex'; el.setAttribute('aria-hidden','false'); el.querySelector('[data-modal-close]').focus(); }
            function closeModal(el){ el.style.display = 'none'; el.setAttribute('aria-hidden','true'); }

            document.addEventListener('click', function(e){
                var open = e.target.closest('[data-modal-open]');
                if(open){
                    var id = open.getAttribute('data-modal-open');
                    var modal = document.getElementById(id);
                    if(modal) openModal(modal);
                }

                var close = e.target.closest('[data-modal-close]');
                if(close){
                    var modal = close.closest('[id]');
                    if(modal) closeModal(modal);
                }
            });

            document.addEventListener('keydown', function(e){
                if(e.key === 'Escape'){
                    document.querySelectorAll('[id]').forEach(function(m){ if(m.style.display !== 'none') closeModal(m); });
                }
            });
        })();
    </script>
    @endpush
@endonce
@props(['id', 'maxWidth'])

@php
$id = $id ?? md5($attributes->wire('model'));

$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth ?? '2xl'];
@endphp

<div
    x-data="{ show: @entangle($attributes->wire('model')) }"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    id="{{ $id }}"
    class="jetstream-modal fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    style="display: none;"
>
    <div x-show="show" class="fixed inset-0 transform transition-all" x-on:click="show = false" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div x-show="show" class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
                    x-trap.inert.noscroll="show"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        {{ $slot }}
    </div>
</div>

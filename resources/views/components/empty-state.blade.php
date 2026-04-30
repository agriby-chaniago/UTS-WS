@props(['title' => 'Tidak Ada Data', 'message' => '', 'icon' => 'inbox'])

<div class="flex flex-col items-center justify-center py-12 px-4">
    @if($icon === 'inbox')
        <svg class="w-16 h-16 text-text/40 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H2.25c-.621 0-1.125.504-1.125 1.125v1.625c0 .621.504 1.125 1.125 1.125z" />
        </svg>
    @elseif($icon === 'search')
        <svg class="w-16 h-16 text-text/40 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0010.5 10.5z" />
        </svg>
    @elseif($icon === 'book')
        <svg class="w-16 h-16 text-text/40 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3.042.525A9.006 9.006 0 002.25 9m14.25 0a9.006 9.006 0 01-5.708 8.25m0 0a8.967 8.967 0 01-5.292-5.25" />
        </svg>
    @else
        <div class="w-16 h-16 text-text/40 mb-4 flex items-center justify-center">
            {{ $icon }}
        </div>
    @endif

    <h3 class="text-lg font-semibold text-text mb-2">{{ $title }}</h3>

    @if($message)
        <p class="text-text/70 text-center max-w-sm">{{ $message }}</p>
    @else
        {{ $slot }}
    @endif
</div>

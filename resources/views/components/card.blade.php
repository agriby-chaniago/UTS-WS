@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'bg-surface rounded-lg p-4 shadow-sm ' . $class]) }}>
    {{ $slot }}
</div>

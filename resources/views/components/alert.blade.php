@props(['type' => 'success', 'class' => ''])

@php
    $variants = [
        'success' => 'bg-green-100 text-green-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-primary/10 text-primary',
    ];

    $classes = ($variants[$type] ?? $variants['info']) . ' rounded-md p-3 text-sm ' . $class;
@endphp

<div role="status" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>

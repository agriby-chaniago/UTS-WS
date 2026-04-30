@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => '', 'error' => null])

<div class="w-full">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-text mb-1">{{ $label }}</label>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full rounded-md border border-surface px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none']) }}
    />

    @if($error)
        <p class="text-red-500 text-sm mt-1">{{ $error }}</p>
    @endif
</div>
@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) !!}>

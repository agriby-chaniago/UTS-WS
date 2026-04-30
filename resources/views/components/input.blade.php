@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => '', 'error' => null])

<div class="w-full">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-text mb-1">{{ $label }}</label>
    @endif

    @php
        $inputValue = $value;
        if ($name) {
            $inputValue = old($name, $value);
        }
        if (is_array($inputValue)) {
            $inputValue = implode(', ', $inputValue);
        }
    @endphp

    <input
        @if($name) name="{{ $name }}" @endif
        id="{{ $name ?? Str::slug($label ?? 'input') }}"
        type="{{ $type }}"
        value="{{ $inputValue }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full rounded-md border border-surface px-3 py-2 text-sm focus:ring-2 focus:ring-accent focus:outline-none']) }}
    />

    @if($error)
        <p class="text-red-500 text-sm mt-1">{{ $error }}</p>
    @endif
</div>

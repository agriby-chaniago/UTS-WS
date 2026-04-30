@props(['class' => ''])

<div class="overflow-x-auto w-full">
    <table class="table-auto w-full text-sm divide-y divide-surface {{ $class }}">
        {{ $slot }}
    </table>
</div>

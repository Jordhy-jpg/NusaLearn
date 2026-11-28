@props([
    'value' => 0,
    'size' => 'md',
])

@php
    $clamped = max(0, min(100, (int) $value));
    $heightClass = $size === 'sm' ? 'h-1.5' : 'h-2.5';
@endphp

<div {{ $attributes->merge(['class' => "w-full overflow-hidden rounded-full bg-slate-200 {$heightClass}"]) }}>
    <div
        class="h-full rounded-full bg-brand transition-all duration-300"
        style="width: {{ $clamped }}%"
    ></div>
</div>

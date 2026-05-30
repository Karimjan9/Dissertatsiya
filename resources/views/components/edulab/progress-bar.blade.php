@props(['value' => 0, 'height' => 'h-2.5'])

@php($percent = min(100, max(0, (int) $value)))

<div {{ $attributes->merge(['class' => "{$height} overflow-hidden rounded-full bg-slate-100"]) }}>
    <div class="{{ $height }} rounded-full bg-emerald-500" style="width: {{ $percent }}%"></div>
</div>

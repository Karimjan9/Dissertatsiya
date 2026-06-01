@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg bg-slate-950 px-4 py-3 text-start text-base font-bold text-white shadow-sm transition duration-150 ease-in-out dl-focus-ring'
            : 'block w-full rounded-lg px-4 py-3 text-start text-base font-bold text-slate-600 transition duration-150 ease-in-out hover:bg-slate-100 hover:text-slate-950 dl-focus-ring';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex h-10 items-center rounded-lg bg-slate-950 px-3 text-sm font-bold leading-5 text-white shadow-sm shadow-slate-950/10 transition duration-150 ease-in-out dl-focus-ring'
            : 'inline-flex h-10 items-center rounded-lg px-3 text-sm font-bold leading-5 text-slate-600 transition duration-150 ease-in-out hover:bg-slate-100 hover:text-slate-950 dl-focus-ring';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

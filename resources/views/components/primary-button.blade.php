<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-10 items-center justify-center rounded-lg border border-transparent bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-sm shadow-slate-950/10 transition duration-150 ease-in-out hover:bg-slate-800 active:bg-slate-900 dl-focus-ring disabled:opacity-40']) }}>
    {{ $slot }}
</button>

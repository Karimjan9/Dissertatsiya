<x-insight-shell title="Predictions" subtitle="Failure prediction, risk prediction and AI recommendation queue" active="predictions">
    <section class="grid gap-5 lg:grid-cols-2">
        @forelse ($predictions as $prediction)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-wide text-fuchsia-600">{{ str($prediction['type'])->replace('_', ' ') }}</p>
                        <h3 class="mt-2 text-lg font-black text-slate-950">{{ $prediction['title'] }}</h3>
                    </div>
                    <span class="rounded-full bg-slate-950 px-3 py-1 text-sm font-black text-white">{{ $prediction['confidence'] }}%</span>
                </div>
                <p class="mt-4 text-sm font-medium text-slate-500">{{ $prediction['signal'] }}</p>
                <div class="mt-4 rounded-lg bg-cyan-50 px-4 py-3 text-sm font-black text-cyan-800">
                    {{ $prediction['action'] }}
                </div>
            </article>
        @empty
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Prediction queue hozircha bo'sh.</p>
            </article>
        @endforelse
    </section>
</x-insight-shell>

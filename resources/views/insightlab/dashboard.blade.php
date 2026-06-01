<x-insight-shell title="Analytics Dashboard" subtitle="Diagnostics, performance trends, weak topic analysis and engagement graphs" active="dashboard">
    <section class="grid gap-4 md:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-bold uppercase tracking-wide text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-black text-slate-950">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</p>
                <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                    <div class="h-1.5 rounded-full {{ $stat['tone'] === 'emerald' ? 'bg-emerald-500' : ($stat['tone'] === 'amber' ? 'bg-amber-500' : ($stat['tone'] === 'cyan' ? 'bg-cyan-500' : 'bg-fuchsia-500')) }}" style="width: {{ is_numeric($stat['value']) ? min(100, max(12, (int) $stat['value'])) : 64 }}%"></div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.35fr_.95fr]">
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-black text-slate-950">Performance Trends</h3>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700">6 month avg</span>
            </div>
            <div class="mt-6 grid h-72 grid-cols-6 items-end gap-4 border-b border-slate-200 px-2">
                @foreach ($performanceTrend as $point)
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <span class="text-xs font-black text-slate-500">{{ $point['value'] }}%</span>
                        <div class="w-full max-w-14 rounded-t-lg bg-gradient-to-t from-fuchsia-600 to-cyan-400" style="height: {{ max(12, $point['value'] * 2) }}px"></div>
                        <span class="h-8 text-xs font-bold text-slate-500">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-lg font-black text-slate-950">Weak Topic Analysis</h3>
            <div class="mt-4 space-y-3">
                @forelse ($weakTopics as $topic)
                    <div>
                        <div class="flex justify-between text-sm">
                            <span class="font-bold text-slate-800">{{ $topic['name'] }}</span>
                            <span class="font-black text-rose-600">{{ $topic['average'] }}%</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-rose-500" style="width: {{ max(6, $topic['average']) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm font-medium text-slate-500">Hali diagnostika ma'lumotlari yo'q.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1fr_1fr]">
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-lg font-black text-slate-950">Engagement Graphs</h3>
            <div class="mt-5 grid gap-3">
                @foreach ($engagement as $day)
                    @php $total = max(1, $day['lessons'] + $day['tests'] + $day['code']); @endphp
                    <div class="grid grid-cols-[48px_minmax(0,1fr)] items-center gap-3">
                        <span class="text-sm font-black text-slate-500">{{ $day['label'] }}</span>
                        <div class="flex h-7 overflow-hidden rounded-lg bg-slate-100">
                            <div class="bg-emerald-500" style="width: {{ ($day['lessons'] / $total) * 100 }}%"></div>
                            <div class="bg-fuchsia-500" style="width: {{ ($day['tests'] / $total) * 100 }}%"></div>
                            <div class="bg-cyan-500" style="width: {{ ($day['code'] / $total) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-lg font-black text-slate-950">AI Recommendations</h3>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recommendations as $item)
                    <div class="py-3">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-bold text-slate-950">{{ $item['title'] }}</p>
                            <span class="rounded-full bg-fuchsia-50 px-2.5 py-1 text-xs font-black text-fuchsia-700">{{ $item['confidence'] }}%</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $item['signal'] }}</p>
                        <p class="mt-2 text-sm font-bold text-cyan-700">{{ $item['action'] }}</p>
                    </div>
                @empty
                    <p class="py-3 text-sm font-medium text-slate-500">Recommendation uchun data hali yetarli emas.</p>
                @endforelse
            </div>
        </article>
    </section>
</x-insight-shell>

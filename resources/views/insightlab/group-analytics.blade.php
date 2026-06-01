<x-insight-shell title="Group Analytics" subtitle="Group comparison, course completion analytics and risk distribution" active="group-analytics">
    <section class="grid gap-4 md:grid-cols-3">
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-wide text-slate-500">Groups</p>
            <p class="mt-3 text-3xl font-black text-slate-950">{{ number_format($groups->count()) }}</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-wide text-slate-500">Avg Progress</p>
            <p class="mt-3 text-3xl font-black text-emerald-700">{{ (int) round($groups->avg('average_progress') ?? 0) }}%</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-wide text-slate-500">High Risk</p>
            <p class="mt-3 text-3xl font-black text-rose-700">{{ $groups->where('risk_level', 'High')->count() }}</p>
        </article>
    </section>

    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Group</th>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Teacher</th>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Students</th>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Test Avg</th>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Course Progress</th>
                    <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Prediction</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($groups as $group)
                    <tr>
                        <td class="px-6 py-4 text-sm font-bold text-slate-950">{{ $group['name'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $group['teacher'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $group['students'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $group['average_score'] }}%</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-2 w-28 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-cyan-500" style="width: {{ $group['average_progress'] }}%"></div>
                                </div>
                                <span class="text-sm font-bold text-slate-600">{{ $group['average_progress'] }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="rounded-full px-2.5 py-1 text-xs font-black {{ $group['risk_level'] === 'High' ? 'bg-rose-100 text-rose-800' : ($group['risk_level'] === 'Medium' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $group['risk_level'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">Guruhlar hali yo'q.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-insight-shell>

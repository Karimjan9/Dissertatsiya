<x-insight-shell title="Student Analytics" subtitle="Student performance, learning gaps and activity heatmap" active="student-analytics">
    <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="text-lg font-black text-slate-950">Student Heatmap</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Student</th>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Group</th>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Tests</th>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Code</th>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Lessons</th>
                            <th class="px-5 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Risk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($students as $student)
                            @php
                                $attempts = $student->testAttempts;
                                $score = (int) round($attempts->filter(fn($attempt) => $attempt->max_score > 0)->map(fn($attempt) => ($attempt->score / $attempt->max_score) * 100)->avg() ?? 0);
                                $tone = $score >= 75 ? 'bg-emerald-100 text-emerald-800' : ($score >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800');
                            @endphp
                            <tr>
                                <td class="px-5 py-4 text-sm font-bold text-slate-950">{{ $student->name }}</td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $student->groups->pluck('name')->join(', ') ?: '-' }}</td>
                                <td class="px-5 py-4 text-sm"><span class="rounded-full px-2.5 py-1 text-xs font-black {{ $tone }}">{{ $score }}%</span></td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $student->submissions->where('status', 'Accepted')->count() }}/{{ $student->submissions->count() }}</td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $student->lessonProgress->where('status', 'completed')->count() }}</td>
                                <td class="px-5 py-4 text-sm text-slate-600">{{ $student->latestRiskScore?->level ?? 'normal' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($students->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $students->links() }}</div>
            @endif
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-lg font-black text-slate-950">Weak Topics</h3>
            <div class="mt-4 space-y-3">
                @forelse ($weakTopics as $topic)
                    <div class="rounded-lg bg-slate-50 p-3">
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="font-bold text-slate-900">{{ $topic['name'] }}</span>
                            <span class="font-black text-rose-600">{{ $topic['average'] }}%</span>
                        </div>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $topic['attempts'] }} attempts</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No weak topic data.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-lg font-black text-slate-950">Latest Attempts</h3>
        <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($attempts as $attempt)
                @php($percent = $attempt->max_score > 0 ? (int) round(($attempt->score / $attempt->max_score) * 100) : 0)
                <div class="rounded-lg border border-slate-100 p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-slate-950">{{ $attempt->user?->name }}</p>
                        <span class="text-sm font-black text-slate-600">{{ $percent }}%</span>
                    </div>
                    <p class="mt-1 text-sm text-slate-500">{{ $attempt->test?->title }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No attempts yet.</p>
            @endforelse
        </div>
    </section>
</x-insight-shell>

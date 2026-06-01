<x-admin-shell title="CoreLab Submissions" subtitle="Coding assessment natijalari, statuslar va runtime monitoring" active="submissions">
    <div class="grid gap-5 md:grid-cols-4">
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Total submissions</p>
            <p class="mt-3 text-3xl font-extrabold text-slate-50">{{ number_format($stats['total']) }}</p>
        </section>
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Accepted</p>
            <p class="mt-3 text-3xl font-extrabold text-emerald-200">{{ number_format($stats['accepted']) }}</p>
        </section>
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Failed</p>
            <p class="mt-3 text-3xl font-extrabold text-rose-200">{{ number_format($stats['failed']) }}</p>
        </section>
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Avg score</p>
            <p class="mt-3 text-3xl font-extrabold text-cyan-200">{{ $stats['avg_score'] }}</p>
        </section>
    </div>

    <section class="mt-5 overflow-hidden rounded-lg border border-cyan-400/10 bg-[#0b1728] shadow-sm shadow-black/30">
        <div class="border-b border-cyan-400/10 px-5 py-4">
            <h2 class="text-xl font-extrabold text-slate-50">Submission Stream</h2>
            <p class="mt-1 text-sm font-medium text-slate-400">Talaba, task, status, ball, test coverage va resource usage.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cyan-400/10">
                <thead class="bg-[#07111f]">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Language</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Tests</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Runtime</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Memory</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyan-400/10">
                    @forelse ($submissions as $submission)
                        <tr class="hover:bg-white/[.03]">
                            <td class="px-6 py-4 text-sm font-bold text-slate-100">
                                {{ $submission->user?->name ?? 'Unknown' }}
                                <div class="mt-1 text-xs font-medium text-slate-500">{{ $submission->user?->login ?? $submission->user?->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                {{ $submission->task?->title ?? $submission->lesson_key ?? '-' }}
                                <div class="mt-1 text-xs text-slate-500">{{ $submission->task?->lesson?->title }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $submission->language }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $submission->status === 'Accepted' ? 'bg-emerald-400/10 text-emerald-200' : 'bg-rose-400/10 text-rose-200' }}">{{ $submission->status ?? '-' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $submission->score }}/{{ $submission->max_score }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $submission->passed_tests }}/{{ $submission->total_tests }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $submission->time ?? '-' }}s</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $submission->memory ?? '-' }} KB</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-400">{{ $submission->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-sm text-slate-400">Hali submission yo'q.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($submissions->hasPages())
            <div class="border-t border-cyan-400/10 px-6 py-4">{{ $submissions->links() }}</div>
        @endif
    </section>
</x-admin-shell>

<x-admin-shell title="CoreLab Tasks" subtitle="Judge System masalalari, test case qamrovi va limit monitoring" active="tasks">
    <div class="grid gap-5 md:grid-cols-3">
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Total tasks</p>
            <p class="mt-3 text-3xl font-extrabold text-slate-50">{{ number_format($tasks->total()) }}</p>
        </section>
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Current page</p>
            <p class="mt-3 text-3xl font-extrabold text-cyan-200">{{ number_format($tasks->count()) }}</p>
        </section>
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm shadow-black/30">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">Mode</p>
            <p class="mt-3 text-3xl font-extrabold text-emerald-200">Judge0</p>
        </section>
    </div>

    <section class="mt-5 overflow-hidden rounded-lg border border-cyan-400/10 bg-[#0b1728] shadow-sm shadow-black/30">
        <div class="flex flex-col gap-3 border-b border-cyan-400/10 px-5 py-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-slate-50">Coding Tasks</h2>
                <p class="mt-1 text-sm font-medium text-slate-400">Public/hidden testlar va execution limitlari nazorat qilinadi.</p>
            </div>
            <a href="{{ route('teacher.judgelab.tasks.create') }}" class="inline-flex items-center justify-center rounded-lg bg-cyan-400 px-4 py-2 text-sm font-extrabold text-[#06101d] hover:bg-cyan-300">
                Yangi masala
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cyan-400/10">
                <thead class="bg-[#07111f]">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Masala</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Course / Lesson</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Topic</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Tests</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-400">Limits</th>
                        <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-400">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyan-400/10">
                    @forelse ($tasks as $task)
                        <tr class="hover:bg-white/[.03]">
                            <td class="px-6 py-4 text-sm font-bold text-slate-100">{{ $task->title }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                {{ $task->course?->title ?? '-' }}
                                <div class="mt-1 text-xs text-slate-500">{{ $task->lesson?->title ?? 'No lesson binding' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $task->topic ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-extrabold text-cyan-200">{{ $task->test_cases_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $task->time_limit_ms }} ms / {{ $task->memory_limit_kb }} KB</td>
                            <td class="px-6 py-4 text-right text-sm">
                                <a href="{{ route('teacher.judgelab.tasks.test-cases.create', $task) }}" class="font-bold text-cyan-300 hover:text-cyan-100">Test case</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-400">Hali masala yo'q.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tasks->hasPages())
            <div class="border-t border-cyan-400/10 px-6 py-4">{{ $tasks->links() }}</div>
        @endif
    </section>
</x-admin-shell>

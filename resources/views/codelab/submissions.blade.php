<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">CodeLab</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Submission history</h2>
            </div>
            <a href="{{ route('codelab.tasks.index') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Task katalogi</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Solved tasks</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['solved_tasks'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Streak</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['streak'] }} kun</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Badges</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @forelse ($stats['badges'] as $badge)
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $badge }}</span>
                        @empty
                            <span class="text-sm text-slate-500">Hali badge yo'q.</span>
                        @endforelse
                    </div>
                </div>
            </section>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-bold text-slate-950">Yuborilgan kodlar tarixi</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Task</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Til</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Ball</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Test</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Runtime</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Memory</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Vaqt</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($submissions as $submission)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-950">
                                        @if ($submission->task)
                                            <a href="{{ route('codelab.tasks.show', $submission->task) }}" class="text-indigo-700 hover:text-indigo-900">{{ $submission->task->title }}</a>
                                            <div class="mt-1 text-xs font-medium text-slate-500">{{ $submission->task->lesson?->title }}</div>
                                        @else
                                            {{ $submission->lesson_key }}
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->language }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $submission->status === 'Accepted' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $submission->status ?? '-' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->score }}/{{ $submission->max_score }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->passed_tests }}/{{ $submission->total_tests }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->time ?? '-' }}s</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->memory ?? '-' }} KB</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $submission->created_at?->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-sm text-slate-500">Hali submission yo'q.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($submissions->hasPages())
                    <div class="border-t border-slate-200 px-6 py-4">{{ $submissions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">CodeLab task</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">{{ $task->title }}</h2>
            </div>
            <a href="{{ route(request()->routeIs('learnlab.*') ? 'learnlab.practice.show' : 'codelab.editor', $task) }}" class="rounded-lg bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Editorni ochish</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:px-8">
            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $task->difficulty === 'easy' ? 'bg-emerald-50 text-emerald-700' : ($task->difficulty === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">{{ $task->difficulty }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $task->topic ?? 'general' }}</span>
                    @if ($solved)<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">accepted</span>@endif
                </div>

                <section class="mt-6">
                    <h3 class="text-lg font-bold text-slate-950">Masala sharti</h3>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $task->statement }}</p>
                </section>

                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    @if ($task->input_format)
                        <section class="rounded-lg bg-slate-50 p-4">
                            <h4 class="font-semibold text-slate-950">Input formati</h4>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $task->input_format }}</p>
                        </section>
                    @endif
                    @if ($task->output_format)
                        <section class="rounded-lg bg-slate-50 p-4">
                            <h4 class="font-semibold text-slate-950">Output formati</h4>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $task->output_format }}</p>
                        </section>
                    @endif
                    @if ($task->sample_input)
                        <section>
                            <h4 class="font-semibold text-slate-950">Namuna input</h4>
                            <pre class="mt-2 overflow-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100">{{ $task->sample_input }}</pre>
                        </section>
                    @endif
                    @if ($task->sample_output)
                        <section>
                            <h4 class="font-semibold text-slate-950">Namuna output</h4>
                            <pre class="mt-2 overflow-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100">{{ $task->sample_output }}</pre>
                        </section>
                    @endif
                </div>

                @if ($task->testCases->isNotEmpty())
                    <section class="mt-8">
                        <h3 class="text-lg font-bold text-slate-950">Public test cases</h3>
                        <div class="mt-3 grid gap-3 md:grid-cols-2">
                            @foreach ($task->testCases as $case)
                                <div class="rounded-lg border border-slate-200 p-4">
                                    <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Score {{ $case->score }}</div>
                                    <pre class="mt-2 max-h-32 overflow-auto rounded bg-slate-950 p-3 text-xs text-slate-100">{{ $case->input_data }}</pre>
                                    <pre class="mt-2 max-h-32 overflow-auto rounded bg-slate-100 p-3 text-xs text-slate-700">{{ $case->expected_output }}</pre>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>

            <aside class="space-y-6">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-950">Runtime limit</h3>
                    <dl class="mt-4 grid gap-3 text-sm">
                        <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><dt>Time</dt><dd class="font-bold">{{ $task->time_limit_ms }} ms</dd></div>
                        <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><dt>Memory</dt><dd class="font-bold">{{ (int) round($task->memory_limit_kb / 1024) }} MB</dd></div>
                        <div class="flex justify-between rounded-lg bg-slate-50 px-3 py-2"><dt>Lesson</dt><dd class="font-bold">{{ $task->lesson?->title ?? '-' }}</dd></div>
                    </dl>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-950">Submission history</h3>
                    <div class="mt-4 divide-y divide-slate-100">
                        @forelse ($attempts as $submission)
                            <div class="py-3 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-semibold text-slate-950">{{ $submission->status }}</span>
                                    <span class="text-slate-500">{{ $submission->created_at?->diffForHumans() }}</span>
                                </div>
                                <div class="mt-1 text-slate-500">{{ $submission->language }} · {{ $submission->passed_tests }}/{{ $submission->total_tests }} tests · {{ $submission->time ?? '-' }}s · {{ $submission->memory ?? '-' }} KB</div>
                            </div>
                        @empty
                            <div class="py-3 text-sm text-slate-500">Hali urinish yo'q.</div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>

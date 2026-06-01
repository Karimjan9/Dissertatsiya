@php
    use Illuminate\Support\Js;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">{{ request()->routeIs('learnlab.*') ? 'LearnLab Practice' : 'CodeLab Editor' }}</p>
                <h2 class="text-2xl font-bold leading-tight text-slate-950">{{ $title }}</h2>
            </div>
            <a href="{{ route(request()->routeIs('learnlab.*') ? 'learnlab.tasks.index' : 'codelab.tasks.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Task List</a>
        </div>
    </x-slot>

    <div class="bg-slate-950 py-4">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div
                x-data="codeLabEditor({{ Js::from($editorConfig) }})"
                data-codelab-editor
                class="grid min-h-[calc(100vh-9rem)] gap-4 xl:grid-cols-[minmax(420px,0.9fr)_minmax(520px,1.1fr)]"
            >
                <section class="overflow-hidden rounded-xl border border-slate-800 bg-white">
                    @if ($task)
                        <div class="border-b border-slate-200 px-5 py-4">
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $task->difficulty === 'easy' ? 'bg-emerald-50 text-emerald-700' : ($task->difficulty === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">{{ ucfirst($task->difficulty) }}</span>
                                @if ($task->topic)<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $task->topic }}</span>@endif
                            </div>
                            <h3 class="mt-3 text-xl font-black text-slate-950">{{ $task->title }}</h3>
                        </div>

                        <div class="max-h-[calc(100vh-15rem)] overflow-y-auto p-5">
                            <section>
                                <h4 class="font-black text-slate-950">Problem statement</h4>
                                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $task->statement }}</p>
                            </section>

                            <div class="mt-6 grid gap-4 md:grid-cols-2">
                                @if ($task->input_format)
                                    <div class="rounded-lg bg-slate-50 p-4"><h4 class="font-bold text-slate-950">Input</h4><p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $task->input_format }}</p></div>
                                @endif
                                @if ($task->output_format)
                                    <div class="rounded-lg bg-slate-50 p-4"><h4 class="font-bold text-slate-950">Output</h4><p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $task->output_format }}</p></div>
                                @endif
                            </div>

                            <section class="mt-6">
                                <h4 class="font-black text-slate-950">Input / Output example</h4>
                                <div class="mt-3 grid gap-3 md:grid-cols-2">
                                    @if ($task->sample_input)<pre class="overflow-auto rounded-lg bg-slate-950 p-4 text-sm text-slate-100">{{ $task->sample_input }}</pre>@endif
                                    @if ($task->sample_output)<pre class="overflow-auto rounded-lg bg-slate-100 p-4 text-sm text-slate-800">{{ $task->sample_output }}</pre>@endif
                                </div>
                            </section>

                            <section class="mt-6">
                                <h4 class="font-black text-slate-950">Test cases</h4>
                                <p class="mt-2 text-sm text-slate-500">Public test cases output bilan ko'rsatiladi. Hidden test cases submit vaqtida tekshiriladi.</p>
                            </section>
                        </div>
                    @else
                        <div class="p-6">
                            <h3 class="text-xl font-black text-slate-950">Playground</h3>
                            <p class="mt-2 text-sm text-slate-600">Kod yozing, custom input bilan run qiling va natijani tekshiring.</p>
                        </div>
                    @endif
                </section>

                <section class="grid gap-4">
                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                        <div class="flex flex-col gap-3 border-b border-slate-800 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="rounded-lg bg-indigo-500 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-white">Monaco</span>
                                <select x-model="language" class="rounded-lg border-slate-700 bg-slate-950 text-sm text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="javascript">JavaScript</option>
                                    <option value="python">Python</option>
                                    <option value="php">PHP</option>
                                    <option value="cpp">C++</option>
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" @click="save" :disabled="saving || running" class="rounded-lg border border-slate-700 px-3 py-2 text-sm font-bold text-slate-200 hover:bg-slate-800 disabled:opacity-60">Save</button>
                                <button type="button" @click="run" :disabled="running || submitting" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-500 disabled:opacity-60">Run</button>
                                <template x-if="submitUrl">
                                    <button type="button" @click="submit" :disabled="running || submitting" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500 disabled:opacity-60">Submit</button>
                                </template>
                            </div>
                        </div>
                        <div x-ref="editor" class="codelab-editor h-[520px]"></div>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                        <section class="rounded-xl border border-slate-800 bg-slate-900 p-4">
                            <label for="stdin" class="text-sm font-bold text-slate-100">Custom input</label>
                            <textarea id="stdin" x-model="stdin" rows="9" class="mt-2 w-full rounded-lg border-slate-700 bg-slate-950 font-mono text-sm text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="stdin..."></textarea>
                        </section>

                        <x-codelab.result-panel />
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>

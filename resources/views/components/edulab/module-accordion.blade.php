@props(['course'])

<div class="space-y-4" x-data="{ open: 0 }">
    @foreach ($course->modules as $moduleIndex => $module)
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <button type="button" @click="open = open === {{ $moduleIndex }} ? -1 : {{ $moduleIndex }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left hover:bg-slate-50">
                <div>
                    <h3 class="font-bold text-slate-950">Module {{ $module->order_number }}: {{ $module->title }}</h3>
                    <p class="mt-1 text-sm text-slate-500">{{ $module->lessons->count() }} lessons</p>
                </div>
                <span class="text-sm font-bold text-slate-500" x-text="open === {{ $moduleIndex }} ? '-' : '+'"></span>
            </button>

            <div x-show="open === {{ $moduleIndex }}" x-transition class="divide-y divide-slate-100 border-t border-slate-100">
                @foreach ($module->lessons as $lesson)
                    @php
                        $done = $lesson->progress->first()?->status === 'completed';
                        $hasTest = $lesson->tests->isNotEmpty();
                        $hasTask = $lesson->tasks->isNotEmpty();
                    @endphp
                    <a href="{{ route(request()->routeIs('learnlab.*') ? 'learnlab.lessons.show' : 'edulab.student.lessons.show', $lesson) }}" class="flex flex-col gap-3 px-5 py-4 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-7 w-7 items-center justify-center rounded-full {{ $done ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }} text-xs font-black">{{ $done ? 'OK' : 'GO' }}</span>
                            <div>
                                <div class="font-semibold text-slate-950">Lesson {{ $lesson->order_number }}: {{ $lesson->title }}</div>
                                <div class="mt-1 flex flex-wrap gap-2 text-xs font-bold">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">{{ $lesson->lesson_type ?? 'text' }}</span>
                                    @if ($hasTest)<span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-700">Test</span>@endif
                                    @if ($hasTask)<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-indigo-700">Coding Task</span>@endif
                                </div>
                            </div>
                        </div>
                        <span class="text-sm font-bold {{ $done ? 'text-emerald-600' : 'text-slate-400' }}">{{ $done ? 'Completed' : 'Open' }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
</div>

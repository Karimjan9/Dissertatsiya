@php
    $courseLessons = $lesson->course->modules->flatMap(fn ($module) => $module->lessons)->values();
    $currentIndex = $courseLessons->search(fn ($item) => $item->id === $lesson->id);
    $nextLesson = $currentIndex === false ? null : $courseLessons->get($currentIndex + 1);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">{{ $lesson->course->title }}</p>
                <h2 class="text-2xl font-bold leading-tight text-slate-950">{{ $lesson->title }}</h2>
            </div>
            <div class="min-w-64 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex justify-between text-sm"><span class="font-semibold text-slate-600">Lesson progress</span><span class="font-black text-slate-950">{{ $courseProgressPercent }}%</span></div>
                <x-edulab.progress-bar :value="$courseProgressPercent" class="mt-2" />
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[320px_minmax(0,1fr)] lg:px-8">
            @if (session('status'))
                <div class="lg:col-span-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif

            <x-edulab.lesson-sidebar :lessons="$courseLessons" :current="$lesson" />

            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">{{ $lesson->lesson_type ?? 'text' }}</span>
                    @foreach ($lesson->tests as $test)<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">Mini test</span>@endforeach
                    @foreach ($lesson->tasks as $task)<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">Coding Practice</span>@endforeach
                </div>

                @if ($lesson->lesson_type === 'video' && $lesson->video_url)
                    <div class="mt-6 overflow-hidden rounded-xl bg-slate-950">
                        <iframe src="{{ $lesson->video_url }}" class="aspect-video w-full" allowfullscreen></iframe>
                    </div>
                @endif

                @if ($lesson->lesson_type === 'file' && $lesson->file_url)
                    <a href="{{ $lesson->file_url }}" target="_blank" class="mt-6 inline-flex rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-700">{{ $lesson->file_name ?: 'Faylni ochish' }}</a>
                @endif

                <section class="mt-6">
                    <h3 class="text-lg font-black text-slate-950">Dars matni</h3>
                    <div class="prose mt-3 max-w-none text-slate-800">{!! nl2br(e($lesson->content)) !!}</div>
                </section>

                @if ($lesson->tests->isNotEmpty() || $lesson->tasks->isNotEmpty())
                    <section class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="text-lg font-black text-slate-950">Practice</h3>
                        <div class="mt-4 grid gap-3 md:grid-cols-2">
                            @foreach ($lesson->tests as $test)
                                <a href="{{ route('student.tests.show', $test) }}" class="rounded-lg border border-amber-200 bg-white px-4 py-3 text-sm font-bold text-amber-700 hover:bg-amber-50">Start Test: {{ $test->title }}</a>
                            @endforeach
                            @foreach ($lesson->tasks as $task)
                                @php($accepted = $task->submissions()->where('user_id', auth()->id())->where('status', 'Accepted')->exists())
                                <a href="{{ route('codelab.editor', $task) }}" class="rounded-lg border border-indigo-200 bg-white px-4 py-3 text-sm font-bold text-indigo-700 hover:bg-indigo-50">
                                    Coding task: {{ $task->title }} {{ $accepted ? '(Completed)' : '' }}
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <form method="POST" action="{{ route('edulab.student.lessons.complete', $lesson) }}" class="mt-8 flex flex-wrap gap-3">
                    @csrf
                    <button class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Mark as completed</button>
                    @if ($nextLesson)
                        <a href="{{ route('edulab.student.lessons.show', $nextLesson) }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Next Lesson</a>
                    @endif
                </form>
            </article>
        </div>
    </div>
</x-app-layout>

@props([
    'course',
    'progress' => 0,
    'href' => null,
    'actionLabel' => 'Continue Learning',
])

@php
    $lessonCount = $course->modules->sum(fn ($module) => $module->lessons->count());
    $nextLesson = $course->modules
        ->flatMap(fn ($module) => $module->lessons)
        ->first(fn ($lesson) => $lesson->progress->first()?->status !== 'completed');
@endphp

<article {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md']) }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wide text-emerald-600">Course Progress {{ (int) $progress }}%</p>
            <h3 class="mt-2 text-lg font-bold text-slate-950">{{ $course->title }}</h3>
            <p class="mt-1 text-sm text-slate-500">{{ $course->teacher?->name ?? 'Teacher tanlanmagan' }}</p>
        </div>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">{{ $lessonCount }} dars</span>
    </div>

    <x-edulab.progress-bar :value="$progress" class="mt-5" />

    <div class="mt-4 rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">
        Next Lesson:
        <span class="font-semibold text-slate-950">{{ $nextLesson?->title ?? 'Barcha darslar tugallangan' }}</span>
    </div>

    @if ($href)
        <a href="{{ $href }}" class="mt-5 inline-flex w-full justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">{{ $actionLabel }}</a>
    @else
        <div class="mt-5">{{ $slot }}</div>
    @endif
</article>

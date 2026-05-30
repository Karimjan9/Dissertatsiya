<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">EduLab</p>
                <h2 class="text-2xl font-bold leading-tight text-slate-950">Learning Dashboard</h2>
            </div>
            @if ($continueLesson)
                <a href="{{ route('edulab.student.lessons.show', $continueLesson) }}" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Continue Learning</a>
            @endif
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-5">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Mening kurslarim</p><p class="mt-2 text-3xl font-black text-slate-950">{{ $stats['courses'] }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Davom etilayotgan darslar</p><p class="mt-2 text-3xl font-black text-slate-950">{{ $stats['in_progress_lessons'] }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Tugallangan darslar</p><p class="mt-2 text-3xl font-black text-slate-950">{{ $stats['completed_lessons'] }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Umumiy progress</p><p class="mt-2 text-3xl font-black text-slate-950">{{ $stats['overall_progress'] }}%</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Oxirgi faoliyat</p><p class="mt-2 text-sm font-bold text-slate-950">{{ $stats['last_activity'] ? \Illuminate\Support\Carbon::parse($stats['last_activity'])->diffForHumans() : '-' }}</p></div>
            </section>

            @if ($continueLesson)
                <section class="rounded-xl border border-emerald-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-bold uppercase tracking-wide text-emerald-600">Continue Learning</p>
                    <div class="mt-2 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-xl font-black text-slate-950">Next Lesson: {{ $continueLesson->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $continueLesson->course?->title }}</p>
                        </div>
                        <a href="{{ route('edulab.student.lessons.show', $continueLesson) }}" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-center text-sm font-bold text-white hover:bg-emerald-700">Open Lesson</a>
                    </div>
                </section>
            @endif

            <section>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-black text-slate-950">Mening kurslarim</h3>
                    <a href="{{ route('edulab.student.courses.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-900">Barchasi</a>
                </div>
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($courses as $course)
                        <x-edulab.course-card :course="$course" :progress="$course->pivot->progress_percent" :href="route('edulab.student.courses.show', $course)" />
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-white p-8 text-sm text-slate-500">Sizda hali kurs yo'q.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

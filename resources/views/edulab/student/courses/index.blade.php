<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">EduLab</p>
            <h2 class="text-2xl font-bold leading-tight text-slate-950">Mening kurslarim</h2>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif

            <section class="mb-8">
                <h3 class="mb-4 text-lg font-black text-slate-950">Mening kurslarim</h3>
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($enrolledCourses as $course)
                        <x-edulab.course-card :course="$course" :progress="$course->pivot->progress_percent" :href="route('edulab.student.courses.show', $course)" />
                    @empty
                        <div class="rounded-xl border border-slate-200 bg-white p-8 text-sm text-slate-500">Sizda hali biriktirilgan kurs yo'q.</div>
                    @endforelse
                </div>
            </section>

            <section>
                <h3 class="mb-4 text-lg font-black text-slate-950">Ochiq kurslar</h3>
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($courses as $course)
                        <x-edulab.course-card :course="$course" :progress="$enrolledCourses->firstWhere('id', $course->id)?->pivot?->progress_percent ?? 0">
                            @if (in_array($course->id, $enrolledCourseIds, true))
                                <a href="{{ route('edulab.student.courses.show', $course) }}" class="inline-flex w-full justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Kirish</a>
                            @else
                                <form method="POST" action="{{ route('edulab.student.courses.enroll', $course) }}">
                                    @csrf
                                    <button class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Kursga yozilish</button>
                                </form>
                            @endif
                        </x-edulab.course-card>
                    @endforeach
                </div>
                <div class="mt-6">{{ $courses->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>

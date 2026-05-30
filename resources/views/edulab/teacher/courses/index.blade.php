<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">EduLab kurslari</h2>
            <a href="{{ route('edulab.teacher.courses.create') }}" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Yangi kurs</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($courses as $course)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-slate-950">{{ $course->title }}</h3>
                                <p class="mt-1 text-sm leading-6 text-slate-500">{{ str($course->description)->limit(120) }}</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $course->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $course->status }}</span>
                        </div>

                        <dl class="mt-5 grid grid-cols-3 gap-3 text-sm">
                            <div class="rounded-lg bg-slate-50 p-3"><dt class="text-slate-500">Modul</dt><dd class="mt-1 text-lg font-bold text-slate-950">{{ $course->modules_count }}</dd></div>
                            <div class="rounded-lg bg-slate-50 p-3"><dt class="text-slate-500">Dars</dt><dd class="mt-1 text-lg font-bold text-slate-950">{{ $course->lessons_count }}</dd></div>
                            <div class="rounded-lg bg-slate-50 p-3"><dt class="text-slate-500">Talaba</dt><dd class="mt-1 text-lg font-bold text-slate-950">{{ $course->students_count }}</dd></div>
                        </dl>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <a href="{{ route('edulab.teacher.courses.show', $course) }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Builder</a>
                            <a href="{{ route('edulab.teacher.courses.enrollment', $course) }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Enrollment</a>
                            <a href="{{ route('edulab.teacher.courses.edit', $course) }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Tahrirlash</a>
                            <form method="POST" action="{{ route('edulab.teacher.courses.destroy', $course) }}" onsubmit="return confirm('Kurs ochirilsinmi?')">
                                @csrf
                                @method('delete')
                                <button class="rounded-md border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">O'chirish</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-gray-200 bg-white p-8 text-sm text-gray-500">Hali kurs yaratilmagan.</div>
                @endforelse
            </div>

            <div class="mt-6">{{ $courses->links() }}</div>
        </div>
    </div>
</x-app-layout>

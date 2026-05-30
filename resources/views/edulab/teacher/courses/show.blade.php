<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-indigo-600">Course Builder</p>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $course->title }}</h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('edulab.teacher.modules.create', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Modul qo'shish</a>
                <a href="{{ route('edulab.teacher.lessons.create', $course) }}" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Dars qo'shish</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="mb-6 grid gap-4 md:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="text-sm text-slate-500">O'qituvchi</div><div class="mt-1 font-bold text-slate-950">{{ $course->teacher?->name ?? '-' }}</div></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="text-sm text-slate-500">Status</div><div class="mt-1 font-bold text-slate-950">{{ $course->status }}</div></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="text-sm text-slate-500">Talabalar</div><div class="mt-1 font-bold text-slate-950">{{ $course->students->count() }}</div></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="text-sm text-slate-500">Darslar</div><div class="mt-1 font-bold text-slate-950">{{ $course->lessons->count() }}</div></div>
            </div>

            <div class="space-y-4">
                @forelse ($course->modules as $module)
                    <section class="rounded-xl border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
                        <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $module->order_number }}. {{ $module->title }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $module->description }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('edulab.teacher.modules.edit', [$course, $module]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Tahrirlash</a>
                                <form method="POST" action="{{ route('edulab.teacher.modules.destroy', [$course, $module]) }}" onsubmit="return confirm('Modul ochirilsinmi?')">@csrf @method('delete')<button class="text-sm font-medium text-rose-600 hover:text-rose-800">O'chirish</button></form>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse ($module->lessons as $lesson)
                                <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $lesson->order_number }}. {{ $lesson->title }}</div>
                                        <div class="mt-1 text-sm text-gray-500">{{ $lesson->lesson_type ?? 'text' }} · test: {{ $lesson->tests->count() }} · coding task: {{ $lesson->tasks->count() }}</div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('edulab.teacher.lessons.edit', [$course, $lesson]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Darsni tahrirlash</a>
                                        <form method="POST" action="{{ route('edulab.teacher.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Dars ochirilsinmi?')">@csrf @method('delete')<button class="text-sm font-medium text-rose-600 hover:text-rose-800">O'chirish</button></form>
                                    </div>
                                </div>
                            @empty
                                <div class="px-5 py-4 text-sm text-gray-500">Bu modulda dars yo'q.</div>
                            @endforelse
                        </div>
                    </section>
                @empty
                    <div class="rounded-lg border border-gray-200 bg-white p-8 text-sm text-gray-500">Avval modul qo'shing.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

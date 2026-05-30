<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">EduLab Teacher Center</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Guruh progressi va kurs nazorati</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('edulab.teacher.courses.create') }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-700">Yangi kurs</a>
                <a href="{{ route('teacher.judgelab.tasks.create') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Coding task</a>
                <a href="{{ route('edulab.analytics') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Analytics</a>
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kurslar</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['courses'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Guruhlar</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['groups'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Studentlar</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['students'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">O'rtacha progress</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['average_progress'] }}%</p>
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-950">Guruh progressi</h3>
                            <p class="mt-1 text-sm text-slate-500">Teacherga biriktirilgan guruhlar bo'yicha kurs holati</p>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($groupRows as $row)
                            @php($tone = $row['average_progress'] >= 75 ? 'bg-emerald-500' : ($row['average_progress'] >= 45 ? 'bg-amber-500' : 'bg-rose-500'))
                            <div class="grid gap-4 px-6 py-5 lg:grid-cols-[220px_minmax(0,1fr)_180px] lg:items-center">
                                <div>
                                    <div class="font-semibold text-slate-950">{{ $row['group']->name }}</div>
                                    <div class="mt-1 text-sm text-slate-500">{{ $row['students_count'] }} student · {{ $row['courses_count'] }} kurs</div>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-600">Progress</span>
                                        <span class="font-bold text-slate-950">{{ $row['average_progress'] }}%</span>
                                    </div>
                                    <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-3 rounded-full {{ $tone }}" style="width: {{ $row['average_progress'] }}%"></div>
                                    </div>
                                </div>
                                <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm">
                                    <div class="font-semibold text-slate-950">{{ $row['behind_count'] }} ortda qolgan</div>
                                    <div class="mt-1 text-slate-500">Oxirgi faollik: {{ $row['last_activity'] ? \Illuminate\Support\Carbon::parse($row['last_activity'])->diffForHumans() : '-' }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-sm text-slate-500">Teacherga guruh biriktirilmagan.</div>
                        @endforelse
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-950">Tezkor amallar</h3>
                        <div class="mt-4 grid gap-3">
                            @foreach ($links as $link)
                                <a href="{{ $link['url'] }}" class="rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">{{ $link['label'] }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-950">Kurslar holati</h3>
                        <div class="mt-4 space-y-4">
                            @forelse ($courses as $course)
                                @php($avg = (int) round($course->students->avg('pivot.progress_percent') ?? 0))
                                <a href="{{ route('edulab.teacher.courses.show', $course) }}" class="block rounded-lg border border-slate-100 p-4 hover:bg-slate-50">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="font-semibold text-slate-950">{{ $course->title }}</span>
                                        <span class="text-sm font-bold text-indigo-700">{{ $avg }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-indigo-600" style="width: {{ $avg }}%"></div></div>
                                    <div class="mt-2 text-xs font-medium text-slate-500">{{ $course->students_count }} student · {{ $course->lessons_count }} dars</div>
                                </a>
                            @empty
                                <div class="text-sm text-slate-500">Kurslar hali yo'q.</div>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </section>
        </div>
    </div>
</x-app-layout>

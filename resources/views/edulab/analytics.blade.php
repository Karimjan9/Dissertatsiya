<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">EduLab analytics</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        <section class="grid gap-4 md:grid-cols-4">
            <div class="rounded-lg bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Kurslar</div><div class="mt-1 text-2xl font-bold text-gray-900">{{ $courses->count() }}</div></div>
            <div class="rounded-lg bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Studentlar</div><div class="mt-1 text-2xl font-bold text-gray-900">{{ $courses->sum(fn($course) => $course->students->count()) }}</div></div>
            <div class="rounded-lg bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Darslar</div><div class="mt-1 text-2xl font-bold text-gray-900">{{ $courses->sum(fn($course) => $course->lessons->count()) }}</div></div>
            <div class="rounded-lg bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Ortga qolganlar</div><div class="mt-1 text-2xl font-bold text-gray-900">{{ $behindStudents->count() }}</div></div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Ortga qolgan studentlar</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($behindStudents as $student)
                        @php($course = $student->courses->first())
                        <div class="py-3 text-sm">
                            <div class="font-medium text-gray-900">{{ $student->name }}</div>
                            <div class="text-gray-500">{{ $course?->title ?? 'Kurs' }} · {{ $course?->pivot?->progress_percent ?? 0 }}% · oxirgi faollik {{ $course?->pivot?->updated_at?->diffForHumans() ?? '-' }}</div>
                        </div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">50% dan past progress topilmadi.</div>
                    @endforelse
                </div>
            </div>
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Ko'p yiqilish bo'lgan darslar</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($hardLessons as $lesson)
                        <div class="py-3 text-sm"><div class="font-medium text-gray-900">{{ $lesson->title }}</div><div class="text-gray-500">{{ $lesson->attempts }} urinish · o'rtacha {{ (int) round($lesson->average_percent ?? 0) }}%</div></div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">Past natijali darslar hali yo'q.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="rounded-lg bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-900">Kurs statistikasi</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead><tr class="text-left text-gray-500"><th class="py-3">Kurs</th><th>Teacher</th><th>Student</th><th>O'rtacha progress</th><th>Dars</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($courses as $course)
                            @php($avg = (int) round($course->students->avg('pivot.progress_percent') ?? 0))
                            <tr><td class="py-3 font-medium text-gray-900">{{ $course->title }}</td><td>{{ $course->teacher?->name ?? '-' }}</td><td>{{ $course->students->count() }}</td><td>{{ $avg }}%</td><td>{{ $course->lessons->count() }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div></div>
</x-app-layout>

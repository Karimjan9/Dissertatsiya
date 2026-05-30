<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Enrollment: {{ $course->title }}</h2></x-slot>
    <div class="py-8"><div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        @if (session('status'))<div class="lg:col-span-2 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>@endif

        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900">Talaba va teacher biriktirish</h3>
            <form method="POST" action="{{ route('edulab.teacher.courses.enrollment.students', $course) }}" class="mt-5 space-y-5">
                @csrf
                <div>
                    <x-input-label for="teacher_id" value="Teacher" />
                    <select id="teacher_id" name="teacher_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Tanlanmagan</option>
                        @foreach ($teachers as $teacher)<option value="{{ $teacher->id }}" @selected($course->teacher_id === $teacher->id)>{{ $teacher->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="student_ids" value="Studentlar" />
                    <select id="student_ids" name="student_ids[]" multiple size="12" class="mt-1 block w-full rounded-md border-gray-300">
                        @foreach ($students as $student)<option value="{{ $student->id }}" @selected($course->students->contains('id', $student->id))>{{ $student->name }} {{ $student->login ? '(' . $student->login . ')' : '' }}</option>@endforeach
                    </select>
                </div>
                <x-primary-button>Saqlash</x-primary-button>
            </form>
        </section>

        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900">Guruh bo'yicha kurs berish</h3>
            <form method="POST" action="{{ route('edulab.teacher.courses.enrollment.group', $course) }}" class="mt-5 flex gap-3">
                @csrf
                <select name="group_id" class="block w-full rounded-md border-gray-300">
                    @foreach ($groups as $group)<option value="{{ $group->id }}">{{ $group->name }} · {{ $group->students->count() }} student</option>@endforeach
                </select>
                <x-primary-button>Biriktirish</x-primary-button>
            </form>

            <div class="mt-8">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Joriy studentlar</h4>
                <div class="mt-3 divide-y divide-gray-100">
                    @forelse ($course->students as $student)
                        <div class="py-3 text-sm"><span class="font-medium text-gray-900">{{ $student->name }}</span><span class="text-gray-500"> · progress {{ $student->pivot->progress_percent }}%</span></div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">Hali student biriktirilmagan.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div></div>
</x-app-layout>

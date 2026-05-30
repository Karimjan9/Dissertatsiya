<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">EduLab progress</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        <section class="grid gap-4 md:grid-cols-3">
            @foreach ($courses as $course)
                @php($avg = (int) round($course->students->avg('pivot.progress_percent') ?? 0))
                <article class="rounded-lg bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900">{{ $course->title }}</h3>
                    <div class="mt-3 h-2 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-indigo-600" style="width: {{ $avg }}%"></div></div>
                    <div class="mt-2 text-sm text-gray-600">{{ $avg }}% o'rtacha · {{ $course->students_count }} student · {{ $course->lessons_count }} dars</div>
                </article>
            @endforeach
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Lesson progress</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($lessonProgress as $item)
                        <div class="py-3 text-sm"><div class="font-medium text-gray-900">{{ $item->user?->name }}</div><div class="text-gray-500">{{ $item->lesson?->title }} · {{ $item->status }} · {{ $item->updated_at?->diffForHumans() }}</div></div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">Ma'lumot yo'q.</div>
                    @endforelse
                </div>
            </div>
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Test natijalari</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($testAttempts as $attempt)
                        @php($percent = $attempt->max_score > 0 ? (int) round(($attempt->score / $attempt->max_score) * 100) : 0)
                        <div class="py-3 text-sm"><div class="font-medium text-gray-900">{{ $attempt->user?->name }}</div><div class="text-gray-500">{{ $attempt->test?->title }} · {{ $percent }}% · {{ $attempt->status }}</div></div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">Test urinishlari yo'q.</div>
                    @endforelse
                </div>
            </div>
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Coding task natijalari</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($submissions as $submission)
                        <div class="py-3 text-sm"><div class="font-medium text-gray-900">{{ $submission->user?->name }}</div><div class="text-gray-500">{{ $submission->task?->title ?? 'Task' }} · {{ $submission->status }} · {{ $submission->score }}/{{ $submission->max_score }}</div></div>
                    @empty
                        <div class="py-3 text-sm text-gray-500">Submission yo'q.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div></div>
</x-app-layout>

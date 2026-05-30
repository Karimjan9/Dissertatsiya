<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">TestLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Testlar</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($tests as $test)
                    <a href="{{ route('student.tests.show', $test) }}" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:border-indigo-300">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">{{ $test->title }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">{{ $test->description }}</p>
                            </div>
                            <span class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">{{ $test->topic ?? 'Umumiy' }}</span>
                        </div>
                        <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                            <span>{{ $test->questions_count }} savol</span>
                            <span>{{ $test->duration_minutes }} daqiqa</span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-lg border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 md:col-span-2 xl:col-span-3">
                        Hali test yo'q.
                    </div>
                @endforelse
            </div>

            @if ($tests->hasPages())
                <div class="mt-4">{{ $tests->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>

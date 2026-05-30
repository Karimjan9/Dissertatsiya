<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-indigo-600">JudgeLab</p>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Masalalar</h2>
            </div>
            <a href="{{ route('teacher.judgelab.tasks.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Yangi masala
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Masala</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Lesson</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Mavzu</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Testlar</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Limit</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($tasks as $task)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $task->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $task->lesson?->title ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $task->topic ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $task->test_cases_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $task->time_limit_ms }} ms / {{ $task->memory_limit_kb }} KB</td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <a href="{{ route('teacher.judgelab.tasks.test-cases.create', $task) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Test case</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Hali masala yo'q.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tasks->hasPages())
                <div class="mt-4">{{ $tasks->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">TestLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Test natijalari</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
            @endif

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Test</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Ball</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Savollar</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Urinish</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Diagnostika</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Sana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($attempts as $attempt)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $attempt->test->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $attempt->score }}/{{ $attempt->max_score }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $attempt->correct_questions }}/{{ $attempt->total_questions }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">#{{ $attempt->attempt_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ data_get($attempt->diagnostic_summary, 'recommendation', '-') }}
                                    @if (filled(data_get($attempt->diagnostic_summary, 'recommendations')))
                                        <div class="mt-2 space-y-1">
                                            @foreach (data_get($attempt->diagnostic_summary, 'recommendations', []) as $recommendation)
                                                <div class="rounded-md bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">
                                                    {{ $recommendation['action'] ?? 'LearnLab tavsiya' }}
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $attempt->submitted_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Hali test natijasi yo'q.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attempts->hasPages())
                <div class="mt-4">{{ $attempts->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>

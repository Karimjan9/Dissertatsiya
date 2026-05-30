<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">TestLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Testlar boshqaruvi</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[420px_minmax(0,1fr)] lg:px-8">
            <form method="POST" action="{{ route('teacher.tests.store') }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                @csrf

                @if (session('status'))
                    <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
                @endif

                <div>
                    <x-input-label for="title" value="Test nomi" />
                    <x-text-input id="title" name="title" class="mt-1 block w-full" required />
                </div>
                <div>
                    <x-input-label for="description" value="Tavsif" />
                    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="topic" value="Mavzu" />
                        <x-text-input id="topic" name="topic" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label for="duration_minutes" value="Vaqt limiti" />
                        <x-text-input id="duration_minutes" name="duration_minutes" type="number" value="30" class="mt-1 block w-full" required />
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="retry_allowed" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    Qayta topshirishga ruxsat
                </label>
                <div class="flex justify-end">
                    <x-primary-button>Test yaratish</x-primary-button>
                </div>
            </form>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Test</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Mavzu</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Savol</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Vaqt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($tests as $test)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $test->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $test->topic ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $test->questions_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $test->duration_minutes }} daqiqa</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">Hali test yo'q.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

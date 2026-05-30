<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">JudgeLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $task->title }} test case</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_420px] lg:px-8">
            <form method="POST" action="{{ route('teacher.judgelab.tasks.test-cases.store', $task) }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                @csrf

                @if (session('status'))
                    <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
                @endif

                <div>
                    <x-input-label for="input_data" value="Input data" />
                    <textarea id="input_data" name="input_data" rows="6" class="mt-1 block w-full rounded-md border-gray-300 font-mono shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                    <x-input-error :messages="$errors->get('input_data')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="expected_output" value="Expected output" />
                    <textarea id="expected_output" name="expected_output" rows="6" class="mt-1 block w-full rounded-md border-gray-300 font-mono shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                    <x-input-error :messages="$errors->get('expected_output')" class="mt-2" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="score" value="Ball" />
                        <x-text-input id="score" name="score" type="number" step="0.01" value="1" class="mt-1 block w-full" required />
                    </div>
                    <label class="flex items-center gap-2 pt-6 text-sm text-gray-700">
                        <input type="checkbox" name="is_hidden" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        Yashirin test
                    </label>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Test case qo'shish</x-primary-button>
                </div>
            </form>

            <aside class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold text-gray-900">Mavjud test case'lar</h3>
                <div class="mt-4 space-y-3">
                    @forelse ($task->testCases as $testCase)
                        <div class="rounded-md border border-gray-200 p-3 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-gray-900">#{{ $testCase->id }}</span>
                                <span class="text-gray-500">{{ $testCase->score }} ball</span>
                            </div>
                            <div class="mt-1 text-xs text-gray-500">{{ $testCase->is_hidden ? 'Hidden' : 'Open' }}</div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Hali test case yo'q.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>

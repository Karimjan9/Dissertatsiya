<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">TestLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Savol qo'shish</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('teacher.questions.store') }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                @csrf

                @if (session('status'))
                    <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-input-label for="test_id" value="Test" />
                        <select id="test_id" name="test_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($tests as $test)
                                <option value="{{ $test->id }}">{{ $test->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="type" value="Savol turi" />
                        <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-input-label for="topic" value="Mavzu" />
                        <x-text-input id="topic" name="topic" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label for="points" value="Ball" />
                        <x-text-input id="points" name="points" type="number" step="0.01" value="1" class="mt-1 block w-full" required />
                    </div>
                </div>

                <div>
                    <x-input-label for="question_text" value="Savol matni" />
                    <textarea id="question_text" name="question_text" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                </div>

                <div>
                    <x-input-label for="code_snippet" value="Kod parchasi" />
                    <textarea id="code_snippet" name="code_snippet" rows="5" class="mt-1 block w-full rounded-md border-gray-300 font-mono shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold text-gray-900">Javoblar</h3>
                    <p class="mt-1 text-sm text-gray-500">To'g'ri javobni checkbox orqali belgilang. Multiple choice uchun bir nechta belgilash mumkin.</p>

                    <div class="mt-4 space-y-3">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="flex gap-3">
                                <input type="checkbox" name="correct[]" value="{{ $i }}" class="mt-3 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <x-text-input name="answers[{{ $i }}]" class="block w-full" placeholder="Javob varianti {{ $i + 1 }}" />
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Savol qo'shish</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

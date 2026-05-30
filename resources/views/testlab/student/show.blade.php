<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">TestLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $test->title }}</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @if ($errors->has('test'))
                <div class="mb-4 rounded-md bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ $errors->first('test') }}</div>
            @endif

            <form method="POST" action="{{ route('student.tests.submit', $test) }}" class="space-y-4">
                @csrf

                <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $test->title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ $test->description }}</p>
                        </div>
                        <div class="text-sm text-gray-500">
                            <div>{{ $test->duration_minutes }} daqiqa</div>
                            <div>{{ $test->retry_allowed ? 'Qayta topshirish mumkin' : 'Bir marta topshiriladi' }}</div>
                        </div>
                    </div>
                </section>

                @foreach ($test->questions as $question)
                    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-indigo-600">{{ $question->topic ?? $test->topic ?? 'Umumiy' }}</p>
                                <h4 class="mt-1 text-base font-semibold text-gray-900">{{ $loop->iteration }}. {{ $question->question_text }}</h4>
                            </div>
                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">{{ $question->points }} ball</span>
                        </div>

                        @if ($question->code_snippet)
                            <pre class="mt-4 overflow-auto rounded-md bg-gray-950 p-4 text-sm text-gray-100">{{ $question->code_snippet }}</pre>
                        @endif

                        <div class="mt-4 space-y-3">
                            @if ($question->type === \App\Models\Question::FILL_BLANK)
                                <x-text-input name="answers[{{ $question->id }}]" class="block w-full" placeholder="Javob..." />
                            @elseif ($question->type === \App\Models\Question::MULTIPLE_CHOICE)
                                @foreach ($question->answers as $answer)
                                    <label class="flex items-start gap-3 rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-700">
                                        <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $answer->id }}" class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span>{{ $answer->answer_text }}</span>
                                    </label>
                                @endforeach
                            @else
                                @foreach ($question->answers as $answer)
                                    <label class="flex items-start gap-3 rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-700">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" class="mt-1 border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span>{{ $answer->answer_text }}</span>
                                    </label>
                                @endforeach
                            @endif
                        </div>
                    </section>
                @endforeach

                <div class="flex justify-end">
                    <x-primary-button>Testni yakunlash</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

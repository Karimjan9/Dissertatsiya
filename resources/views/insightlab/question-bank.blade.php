<x-insight-shell title="Question Bank" subtitle="Question types, topics and grading keys" active="question-bank">
    <div class="grid gap-6 xl:grid-cols-[440px_minmax(0,1fr)]">
        <form method="POST" action="{{ route('insightlab.questions.store') }}" class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            @if (session('status'))
                <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="test_id" value="Test" />
                    <select id="test_id" name="test_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                        @foreach ($tests as $test)
                            <option value="{{ $test->id }}">{{ $test->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="type" value="Savol turi" />
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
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
                <textarea id="question_text" name="question_text" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required></textarea>
            </div>

            <div>
                <x-input-label for="code_snippet" value="Kod parchasi" />
                <textarea id="code_snippet" name="code_snippet" rows="4" class="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500"></textarea>
            </div>

            <div class="rounded-md border border-slate-200 p-4">
                <h3 class="text-sm font-black text-slate-900">Answers</h3>
                <div class="mt-4 space-y-3">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="flex gap-3">
                            <input type="checkbox" name="correct[]" value="{{ $i }}" class="mt-3 rounded border-gray-300 text-fuchsia-600 shadow-sm focus:ring-fuchsia-500">
                            <x-text-input name="answers[{{ $i }}]" class="block w-full" placeholder="Javob varianti {{ $i + 1 }}" />
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex justify-end">
                <x-primary-button>Savol qo'shish</x-primary-button>
            </div>
        </form>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Question</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Test</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Topic</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Points</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($questions as $question)
                        <tr>
                            <td class="max-w-sm px-6 py-4 text-sm font-bold text-slate-950">{{ str($question->question_text)->limit(80) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $question->test?->title ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $question->topic ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $types[$question->type] ?? $question->type }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $question->points }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Hali savol yo'q.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($questions->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $questions->links() }}</div>
            @endif
        </section>
    </div>
</x-insight-shell>

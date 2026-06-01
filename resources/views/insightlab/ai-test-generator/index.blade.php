<x-insight-shell title="AI Test Generator" subtitle="Structured AI test drafts for teacher review" active="ai-test-generator">
    <div class="grid gap-6 xl:grid-cols-[440px_minmax(0,1fr)]">
        <form method="POST" action="{{ route('insightlab.ai-test-generator.store') }}" class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            @if (session('status'))
                <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <x-input-label for="topic" value="Mavzu" />
                <x-text-input id="topic" name="topic" value="{{ old('topic', 'Laravel Middleware') }}" class="mt-1 block w-full" required />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="level" value="Daraja" />
                    <select id="level" name="level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                        @foreach ($levels as $value => $label)
                            <option value="{{ $value }}" @selected(old('level') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="question_count" value="Savollar soni" />
                    <select id="question_count" name="question_count" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                        @foreach ([10, 20, 30] as $count)
                            <option value="{{ $count }}" @selected((int) old('question_count', 10) === $count)>{{ $count }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="question_type" value="Savol turi" />
                    <select id="question_type" name="question_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                        @foreach ($questionTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('question_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="language" value="Til" />
                    <select id="language" name="language" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                        @foreach ($languages as $value => $label)
                            <option value="{{ $value }}" @selected(old('language') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <x-input-label for="difficulty_balance" value="Qiyinlik balansi" />
                <select id="difficulty_balance" name="difficulty_balance" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                    @foreach (['70% easy, 20% medium, 10% hard', '50% easy, 35% medium, 15% hard', '30% easy, 45% medium, 25% hard'] as $balance)
                        <option value="{{ $balance }}" @selected(old('difficulty_balance') === $balance)>{{ $balance }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end">
                <x-primary-button>Generate Test</x-primary-button>
            </div>
        </form>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h3 class="text-base font-black text-slate-950">Generated Drafts</h3>
            </div>
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Topic</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Level</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Questions</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Preview</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($generations as $generation)
                        <tr>
                            <td class="px-6 py-4 text-sm font-bold text-slate-950">{{ $generation->topic }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ str($generation->level)->headline() }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $generation->status }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $generation->test?->questions_count ?? $generation->question_count }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('insightlab.ai-test-generator.show', $generation) }}" class="font-bold text-fuchsia-700 hover:text-fuchsia-900">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Hali AI draft yo'q.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($generations->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $generations->links() }}</div>
            @endif
        </section>
    </div>
</x-insight-shell>

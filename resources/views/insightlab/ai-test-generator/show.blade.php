<x-insight-shell title="AI Generated Test - Draft" subtitle="Anonim preview, edit, regenerate and approve" active="ai-test-generator">
    @if (session('status'))
        <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="rounded-md bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-wide text-fuchsia-600">{{ str($generation->level)->headline() }} · {{ str($generation->language)->headline() }}</p>
                <h3 class="mt-1 text-xl font-black text-slate-950">{{ $generation->test?->title ?? $generation->topic }}</h3>
                <p class="mt-2 max-w-3xl text-sm font-medium text-slate-600">{{ $generation->test?->description }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('insightlab.ai-test-generator.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Back</a>
                @if ($generation->status !== \App\Models\AiTestGeneration::STATUS_APPROVED)
                    <form method="POST" action="{{ route('insightlab.ai-test-generator.approve', $generation) }}">
                        @csrf
                        <x-primary-button>Approve</x-primary-button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-lg bg-slate-50 px-4 py-3">
                <div class="text-xs font-black uppercase text-slate-500">Status</div>
                <div class="mt-1 text-sm font-bold text-slate-950">{{ $generation->status }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 px-4 py-3">
                <div class="text-xs font-black uppercase text-slate-500">Topic</div>
                <div class="mt-1 text-sm font-bold text-slate-950">{{ $generation->topic }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 px-4 py-3">
                <div class="text-xs font-black uppercase text-slate-500">Type</div>
                <div class="mt-1 text-sm font-bold text-slate-950">{{ $questionTypes[$generation->question_type] ?? $generation->question_type }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 px-4 py-3">
                <div class="text-xs font-black uppercase text-slate-500">Balance</div>
                <div class="mt-1 text-sm font-bold text-slate-950">{{ $generation->difficulty_balance }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 px-4 py-3">
                <div class="text-xs font-black uppercase text-slate-500">Score</div>
                <div class="mt-1 text-sm font-bold text-slate-950">{{ $generation->test?->total_score ?? 0 }}</div>
            </div>
        </div>
    </section>

    <div class="space-y-5">
        @foreach ($generation->test?->questions ?? [] as $question)
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-wide text-slate-500">
                            Question {{ $question->position }} · {{ $question->difficulty ?? 'easy' }} · {{ $question->bloom_taxonomy ?? 'understand' }} · quality {{ $question->quality_score ?? '-' }}
                        </p>
                        <h4 class="mt-1 text-lg font-black text-slate-950">{{ $question->question_text }}</h4>
                        @if ($question->explanation)
                            <p class="mt-2 text-sm font-medium text-slate-600">AI explanation: {{ $question->explanation }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('insightlab.ai-test-generator.questions.regenerate', [$generation, $question]) }}">
                            @csrf
                            <button class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm font-bold text-amber-700 hover:bg-amber-100">Regenerate</button>
                        </form>
                        <form method="POST" action="{{ route('insightlab.ai-test-generator.questions.destroy', [$generation, $question]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-bold text-rose-700 hover:bg-rose-100">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach ($question->answers as $answer)
                        <div class="rounded-lg border {{ $answer->is_correct ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-slate-50' }} px-4 py-3 text-sm font-semibold text-slate-800">
                            <span class="font-black">{{ chr(64 + $loop->iteration) }})</span>
                            {{ $answer->answer_text }}
                            @if ($answer->is_correct)
                                <span class="ml-2 text-xs font-black uppercase text-emerald-700">correct</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <details class="mt-5">
                    <summary class="cursor-pointer text-sm font-black text-fuchsia-700">Edit</summary>
                    <form method="POST" action="{{ route('insightlab.ai-test-generator.questions.update', [$generation, $question]) }}" class="mt-4 space-y-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="question_text_{{ $question->id }}" value="Savol matni" />
                            <textarea id="question_text_{{ $question->id }}" name="question_text" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>{{ old("question_text_{$question->id}", $question->question_text) }}</textarea>
                        </div>

                        <div class="grid gap-4 md:grid-cols-4">
                            <div>
                                <x-input-label for="difficulty_{{ $question->id }}" value="Difficulty" />
                                <select id="difficulty_{{ $question->id }}" name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500" required>
                                    @foreach (['easy', 'medium', 'hard'] as $difficulty)
                                        <option value="{{ $difficulty }}" @selected($question->difficulty === $difficulty)>{{ $difficulty }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="bloom_taxonomy_{{ $question->id }}" value="Bloom" />
                                <select id="bloom_taxonomy_{{ $question->id }}" name="bloom_taxonomy" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500">
                                    @foreach (['remember', 'understand', 'apply', 'analyze'] as $tag)
                                        <option value="{{ $tag }}" @selected($question->bloom_taxonomy === $tag)>{{ $tag }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="quality_score_{{ $question->id }}" value="Quality" />
                                <x-text-input id="quality_score_{{ $question->id }}" name="quality_score" type="number" min="1" max="100" value="{{ $question->quality_score }}" class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="points_{{ $question->id }}" value="Ball" />
                                <x-text-input id="points_{{ $question->id }}" name="points" type="number" step="0.01" min="0.01" value="{{ $question->points }}" class="mt-1 block w-full" required />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="explanation_{{ $question->id }}" value="Explanation" />
                            <textarea id="explanation_{{ $question->id }}" name="explanation" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500">{{ $question->explanation }}</textarea>
                        </div>

                        <div class="space-y-3">
                            <div class="text-sm font-black text-slate-900">Answers</div>
                            @foreach ($question->answers as $answer)
                                <div class="flex gap-3">
                                    <input type="checkbox" name="correct[]" value="{{ $loop->index }}" @checked($answer->is_correct) class="mt-3 rounded border-gray-300 text-fuchsia-600 shadow-sm focus:ring-fuchsia-500">
                                    <x-text-input name="answers[{{ $loop->index }}]" value="{{ $answer->answer_text }}" class="block w-full" required />
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>Save</x-primary-button>
                        </div>
                    </form>
                </details>
            </section>
        @endforeach
    </div>
</x-insight-shell>

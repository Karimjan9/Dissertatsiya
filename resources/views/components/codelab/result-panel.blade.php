<section {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm']) }}>
    <div class="flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-950">Result</h3>
        <span class="text-xs font-semibold text-slate-500" x-text="meta"></span>
    </div>
    <div class="mt-3 rounded-lg bg-slate-950 p-4">
        <div class="flex items-center justify-between gap-3">
            <span class="text-sm font-black" :class="status === 'Accepted' ? 'text-emerald-400' : (status.includes('Wrong') || status.includes('Error') ? 'text-rose-400' : 'text-slate-300')" x-text="status"></span>
            <span class="text-xs font-semibold text-slate-400" x-text="scoreLabel"></span>
        </div>
        <pre class="mt-3 min-h-32 overflow-auto text-sm leading-6 text-slate-100" x-text="displayOutput"></pre>
    </div>

    <template x-if="judgeResults.length">
        <div class="mt-4 space-y-2">
            <template x-for="(result, index) in judgeResults" :key="index">
                <div class="rounded-lg border border-slate-200 p-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-slate-800" x-text="result.is_hidden ? `Hidden test ${index + 1}` : `Public test ${index + 1}`"></span>
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold" :class="result.status === 'Accepted' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'" x-text="result.status"></span>
                    </div>
                    <div class="mt-2 text-xs text-slate-500" x-text="`${result.score}/${result.max_score} ball`"></div>
                    <template x-if="!result.is_hidden && result.actual_output">
                        <pre class="mt-2 max-h-24 overflow-auto rounded bg-slate-950 p-2 text-xs text-slate-100" x-text="result.actual_output"></pre>
                    </template>
                </div>
            </template>
        </div>
    </template>
</section>

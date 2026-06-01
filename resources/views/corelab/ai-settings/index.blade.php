<x-admin-shell title="AI API Settings" subtitle="OpenAI key status, token usage, generation logs and human-in-the-loop security" active="ai-settings">
    <div class="grid gap-5 xl:grid-cols-4">
        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm">
            <div class="text-sm font-bold uppercase tracking-wide text-slate-400">API key</div>
            <div class="mt-2 text-2xl font-black {{ $apiKeyConfigured ? 'text-emerald-300' : 'text-rose-300' }}">
                {{ $apiKeyConfigured ? 'Configured' : 'Missing' }}
            </div>
            <p class="mt-2 text-sm font-medium text-slate-400">`OPENAI_API_KEY`, `OPEN_AI_TOKEN` yoki `open_ai_token` orqali o'qiladi.</p>
        </section>

        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm">
            <div class="text-sm font-bold uppercase tracking-wide text-slate-400">Model</div>
            <div class="mt-2 text-2xl font-black text-cyan-100">{{ $model }}</div>
            <p class="mt-2 text-sm font-medium text-slate-400">Timeout: {{ $timeout }}s</p>
        </section>

        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm">
            <div class="text-sm font-bold uppercase tracking-wide text-slate-400">Generations</div>
            <div class="mt-2 text-2xl font-black text-cyan-100">{{ $stats['generations'] }}</div>
            <p class="mt-2 text-sm font-medium text-slate-400">{{ $stats['approved'] }} approved · {{ $stats['rejected'] }} rejected</p>
        </section>

        <section class="rounded-lg border border-cyan-400/10 bg-[#0b1728] p-5 shadow-sm">
            <div class="text-sm font-bold uppercase tracking-wide text-slate-400">Token usage</div>
            <div class="mt-2 text-2xl font-black text-cyan-100">{{ number_format($stats['tokens']) }}</div>
            <p class="mt-2 text-sm font-medium text-slate-400">Generation va regenerate so'rovlari yig'indisi.</p>
        </section>
    </div>

    <section class="mt-6 overflow-hidden rounded-lg border border-cyan-400/10 bg-[#0b1728] shadow-sm">
        <div class="border-b border-cyan-400/10 px-6 py-4">
            <h3 class="text-lg font-black text-slate-50">Generation Logs</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cyan-400/10">
                <thead class="bg-[#07111f]">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Topic</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Teacher</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Model</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Tokens</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Security</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-400">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyan-400/10">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-6 py-4 text-sm font-bold text-slate-100">{{ $log->topic }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $log->teacher?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $log->model ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $log->status }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                {{ number_format($log->total_tokens) }}
                                <div class="text-xs text-slate-500">{{ $log->input_tokens }} in · {{ $log->output_tokens }} out · {{ $log->cached_tokens }} cached</div>
                            </td>
                            <td class="max-w-xs px-6 py-4 text-sm text-slate-300">
                                <div class="font-bold text-cyan-100">{{ $log->moderation_status }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $log->security_notes ?? $log->error_message ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-400">Hali AI generation log yo'q.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-cyan-400/10 px-6 py-4">{{ $logs->links() }}</div>
        @endif
    </section>
</x-admin-shell>

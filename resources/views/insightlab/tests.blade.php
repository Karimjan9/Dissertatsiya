<x-insight-shell title="Testing System" subtitle="Quiz builder, attempts, auto grading and timer setup" active="tests">
    <div class="grid gap-6 lg:grid-cols-[420px_minmax(0,1fr)]">
        <form method="POST" action="{{ route('insightlab.tests.store') }}" class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            @if (session('status'))
                <div class="rounded-md bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
            @endif

            <div>
                <x-input-label for="title" value="Test nomi" />
                <x-text-input id="title" name="title" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="description" value="Tavsif" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500"></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="topic" value="Mavzu" />
                    <x-text-input id="topic" name="topic" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="duration_minutes" value="Timer" />
                    <x-text-input id="duration_minutes" name="duration_minutes" type="number" value="30" class="mt-1 block w-full" required />
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="retry_allowed" value="1" checked class="rounded border-gray-300 text-fuchsia-600 shadow-sm focus:ring-fuchsia-500">
                Retry allowed
            </label>
            <div class="flex justify-end">
                <x-primary-button>Test yaratish</x-primary-button>
            </div>
        </form>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Test</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Topic</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Questions</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Attempts</th>
                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-wide text-slate-500">Timer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tests as $test)
                        <tr>
                            <td class="px-6 py-4 text-sm font-bold text-slate-950">{{ $test->title }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->topic ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->source ?? 'manual' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->status ?? ($test->is_active ? 'approved' : 'draft') }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->questions_count }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->attempts_count }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $test->duration_minutes }} min</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">Hali test yo'q.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($tests->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $tests->links() }}</div>
            @endif
        </section>
    </div>
</x-insight-shell>

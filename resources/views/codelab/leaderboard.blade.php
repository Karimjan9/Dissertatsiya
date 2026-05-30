<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">CodeLab rating</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Leaderboard</h2>
            </div>
            <a href="{{ route('codelab.tasks.index') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Task katalogi</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[320px_minmax(0,1fr)] lg:px-8">
            <aside class="space-y-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Mening solved tasklarim</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $myStats['solved_tasks'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Streak</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $myStats['streak'] }} kun</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Badges</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @forelse ($myStats['badges'] as $badge)
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ $badge }}</span>
                        @empty
                            <span class="text-sm text-slate-500">Hali badge yo'q.</span>
                        @endforelse
                    </div>
                </div>
            </aside>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-base font-bold text-slate-950">Top studentlar</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($rows as $row)
                        <div class="grid gap-4 px-6 py-5 md:grid-cols-[72px_minmax(0,1fr)_150px_180px] md:items-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $row['rank'] <= 3 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }} text-lg font-black">#{{ $row['rank'] }}</div>
                            <div>
                                <div class="font-bold text-slate-950">{{ $row['user']->name }}</div>
                                <div class="mt-1 text-sm text-slate-500">{{ $row['user']->login }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-slate-500">Solved</div>
                                <div class="font-bold text-slate-950">{{ $row['solved_tasks'] }}</div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($row['badges'] as $badge)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">{{ $badge }}</span>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-slate-500">Leaderboard hali bo'sh.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

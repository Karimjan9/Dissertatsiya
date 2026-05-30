<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">CodeLab topics</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Topiclar bo'yicha masalalar</h2>
            </div>
            <a href="{{ route('codelab.tasks.index') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Task katalogi</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($topics as $topic)
                    @php($percent = $topic['tasks_count'] > 0 ? min(100, (int) round(($topic['accepted_count'] / $topic['tasks_count']) * 100)) : 0)
                    <a href="{{ route('codelab.tasks.index', ['topic' => $topic['name']]) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-bold text-slate-950">{{ $topic['name'] }}</h3>
                            <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">{{ $topic['tasks_count'] }}</span>
                        </div>
                        <div class="mt-4 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-indigo-600" style="width: {{ $percent }}%"></div></div>
                        <p class="mt-3 text-sm text-slate-500">{{ $topic['accepted_count'] }} accepted submission</p>
                    </a>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-4">Topiclar hali yo'q.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

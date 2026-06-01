<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">{{ request()->routeIs('learnlab.*') ? 'LearnLab Practice' : 'CodeLab' }}</p>
                <h2 class="text-2xl font-bold leading-tight text-gray-900">Coding task katalogi</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route(request()->routeIs('learnlab.*') ? 'learnlab.leaderboard' : 'codelab.leaderboard') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Leaderboard</a>
                <a href="{{ route('codelab.topics') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Topics</a>
                @if (auth()->user()->hasAnyRole([\App\Models\Role::TEACHER, \App\Models\Role::SUPER_ADMIN]))
                    <a href="{{ route('codelab.tasks.create') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Yangi task</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route(request()->routeIs('learnlab.*') ? 'learnlab.tasks.index' : (request()->routeIs('codelab.*') ? 'codelab.tasks.index' : 'student.tasks.index')) }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="grid gap-3 md:grid-cols-[minmax(0,1fr)_220px_160px]">
                    <select name="topic" class="rounded-lg border-slate-300 text-sm">
                        <option value="">Barcha topiclar</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic }}" @selected($currentTopic === $topic)>{{ $topic }}</option>
                        @endforeach
                    </select>
                    <select name="difficulty" class="rounded-lg border-slate-300 text-sm">
                        <option value="">Barcha difficulty</option>
                        @foreach (['easy', 'medium', 'hard'] as $difficulty)
                            <option value="{{ $difficulty }}" @selected($currentDifficulty === $difficulty)>{{ $difficulty }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
                </div>
            </form>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($tasks as $task)
                    @php($solved = in_array($task->id, $solvedTaskIds, true))
                    <x-codelab.task-card :task="$task" :solved="$solved" />
                @empty
                    <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-3">
                        Hali masala yo'q.
                    </div>
                @endforelse
            </div>

            @if ($tasks->hasPages())
                <div>{{ $tasks->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>

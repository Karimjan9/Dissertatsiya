@props(['task', 'solved' => false])

<article {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md']) }}>
    <div class="flex flex-wrap gap-2">
        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $task->difficulty === 'easy' ? 'bg-emerald-50 text-emerald-700' : ($task->difficulty === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">{{ ucfirst($task->difficulty) }}</span>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $task->topic ?? 'General' }}</span>
        @if ($solved)<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">Solved</span>@endif
    </div>
    <h3 class="mt-4 text-lg font-bold text-slate-950">{{ $task->title }}</h3>
    <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $task->description ?? $task->statement }}</p>
    <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
        <span>Solved: {{ $task->accepted_count ?? 0 }} students</span>
        <span>{{ $task->test_cases_count }} tests</span>
    </div>
    <div class="mt-5 flex gap-2">
        <a href="{{ route('codelab.tasks.show', $task) }}" class="flex-1 rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Details</a>
        <a href="{{ route('codelab.editor', $task) }}" class="flex-1 rounded-lg bg-slate-950 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-slate-800">Start</a>
    </div>
</article>

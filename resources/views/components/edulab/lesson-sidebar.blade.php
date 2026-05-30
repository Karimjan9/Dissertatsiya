@props(['lessons', 'current'])

<aside {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm']) }}>
    <h3 class="font-bold text-slate-950">Module lessons</h3>
    <div class="mt-4 space-y-2">
        @foreach ($lessons as $item)
            @php($done = $item->progress->first()?->status === 'completed')
            <a href="{{ route('edulab.student.lessons.show', $item) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm {{ $item->id === $current->id ? 'bg-emerald-50 font-bold text-emerald-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $done ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }} text-[10px] font-black">{{ $done ? 'OK' : $item->order_number }}</span>
                <span class="min-w-0 truncate">{{ $item->title }}</span>
            </a>
        @endforeach
    </div>
</aside>

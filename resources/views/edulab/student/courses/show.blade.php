<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Course Detail</p>
                <h2 class="text-2xl font-bold leading-tight text-slate-950">{{ $course->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Teacher: {{ $course->teacher?->name ?? 'Tanlanmagan' }}</p>
            </div>
            <div class="min-w-64 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex justify-between text-sm"><span class="font-semibold text-slate-600">Progress</span><span class="font-black text-slate-950">{{ $progressPercent }}%</span></div>
                <x-edulab.progress-bar :value="$progressPercent" class="mt-2" />
            </div>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <x-edulab.module-accordion :course="$course" />
        </div>
    </div>
</x-app-layout>

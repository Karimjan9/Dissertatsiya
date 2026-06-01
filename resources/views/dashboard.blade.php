<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-wide text-teal-700">Workspace</p>
                <h2 class="mt-1 text-2xl font-black leading-tight text-slate-950">
                    {{ __('Dashboard') }}
                </h2>
            </div>
            <div class="text-sm font-semibold text-slate-500">
                {{ auth()->user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="dl-surface rounded-lg p-6">
                <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-center">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-slate-500">DasturLab Ecosystem</p>
                        <h3 class="mt-2 text-3xl font-black text-slate-950">Learning, coding and analytics in one flow</h3>
                        <p class="mt-3 max-w-2xl text-base font-medium leading-7 text-slate-600">
                            Platformangiz tayyor. Rolingizga mos workspace yuqoridagi navigatsiya orqali ochiladi.
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                        <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-teal-200 hover:bg-teal-50">Dashboard</a>
                        @if (auth()->user()->hasAnyRole([\App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN]))
                            <a href="{{ route('corelab.dashboard') }}" class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-teal-200 hover:bg-teal-50">CoreLab</a>
                            <a href="{{ route('insightlab.dashboard') }}" class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-teal-200 hover:bg-teal-50">InsightLab</a>
                        @endif
                        @if (auth()->user()->hasRole(\App\Models\Role::STUDENT))
                            <a href="{{ route('learnlab.dashboard') }}" class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-teal-200 hover:bg-teal-50">LearnLab</a>
                            <a href="{{ route('codelab.tasks.index') }}" class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-800 transition hover:border-teal-200 hover:bg-teal-50">CodeLab</a>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

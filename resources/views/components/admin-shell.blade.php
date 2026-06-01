@props([
    'title',
    'subtitle' => null,
    'active' => 'dashboard',
])

@php
    $isCoreLab = request()->routeIs('corelab.*') || request()->is('CoreLab*');
    $routeFor = function (string $adminRoute) use ($isCoreLab): string {
        if (! $isCoreLab) {
            return route($adminRoute);
        }

        return match ($adminRoute) {
            'admin.dashboard' => route('corelab.dashboard'),
            'admin.users.index' => route('corelab.users.index'),
            'admin.groups.index' => route('corelab.groups.index'),
            'admin.courses.index' => route('corelab.courses.index'),
            'admin.users.risk' => route('corelab.risk-monitor'),
            'admin.reports.index' => route('corelab.analytics'),
            'admin.settings.index' => route('corelab.ai-settings'),
            default => route($adminRoute),
        };
    };

    $usersOpen = in_array($active, ['users', 'users-create', 'users-risk', 'users-audit'], true);
    $teachersOpen = in_array($active, ['teachers', 'teachers-intelligence', 'teachers-intervention'], true);
    $studentsOpen = in_array($active, ['students'], true);
    $mainNav = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'url' => $routeFor('admin.dashboard')],
        ['key' => 'students', 'label' => 'Talabalar', 'icon' => 'student', 'url' => route('admin.students.index')],
        ['key' => 'groups', 'label' => 'Guruhlar', 'icon' => 'group', 'url' => $routeFor('admin.groups.index')],
        ['key' => 'courses', 'label' => 'Kurslar', 'icon' => 'book', 'url' => $routeFor('admin.courses.index')],
        ['key' => 'tasks', 'label' => 'Tasks', 'icon' => 'book', 'url' => route('corelab.tasks.index')],
        ['key' => 'submissions', 'label' => 'Submissions', 'icon' => 'chart', 'url' => route('corelab.submissions.index')],
        ['key' => 'ai-settings', 'label' => 'AI Settings', 'icon' => 'settings', 'url' => route('corelab.ai-settings')],
        ['key' => 'reports', 'label' => 'Analytics', 'icon' => 'chart', 'url' => $routeFor('admin.reports.index')],
        ['key' => 'settings', 'label' => 'Sozlamalar', 'icon' => 'settings', 'url' => route('admin.settings.index')],
    ];

    $userNav = [
        ['key' => 'users', 'label' => 'Barcha foydalanuvchilar', 'url' => $routeFor('admin.users.index')],
        ['key' => 'users-risk', 'label' => 'Risk monitor', 'url' => $routeFor('admin.users.risk')],
        ['key' => 'users-audit', 'label' => 'Audit va akkauntlar', 'url' => route('admin.users.audit')],
    ];

    $teacherNav = [
        ['key' => 'teachers', 'label' => "Barcha o'qituvchilar", 'url' => route('admin.teachers.index')],
        ['key' => 'teachers-intelligence', 'label' => 'Performance & workload', 'url' => route('admin.teachers.intelligence')],
        ['key' => 'teachers-intervention', 'label' => 'Teacher intervention', 'url' => route('admin.teachers.intervention')],
    ];

    $studentNav = [
        ['key' => 'students', 'label' => 'Main students', 'url' => route('admin.students.index')],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }} - CoreLab Control Center</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/insightlab-favicon.svg') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#07111f] text-slate-100">
            <div class="grid min-h-screen lg:grid-cols-[316px_minmax(0,1fr)]">
                <aside class="flex flex-col border-r border-cyan-400/10 bg-[#06101d] px-4 py-6 text-white shadow-2xl shadow-black/40 lg:min-h-screen">
                    <div class="flex items-center gap-3 px-2">
                        <x-admin-icon name="logo" class="h-14 w-14 text-cyan-300" />
                        <div>
                            <div class="text-2xl font-extrabold leading-7"><span class="text-cyan-300">Core</span>Lab</div>
                            <div class="text-lg font-medium text-slate-300">Control Center</div>
                        </div>
                    </div>

                    <nav class="mt-12 space-y-3" x-data="{ usersOpen: @js($usersOpen), teachersOpen: @js($teachersOpen), studentsOpen: @js($studentsOpen) }">
                        <a href="{{ $routeFor('admin.dashboard') }}" class="flex items-center gap-5 rounded-lg px-5 py-4 text-xl font-semibold transition {{ $active === 'dashboard' ? 'bg-cyan-400/15 text-cyan-100 ring-1 ring-cyan-300/30 shadow-lg shadow-cyan-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <x-admin-icon name="home" class="h-7 w-7 shrink-0" />
                            <span>Dashboard</span>
                        </a>

                        <div>
                            <button type="button" @click="usersOpen = ! usersOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $usersOpen ? 'bg-cyan-400/15 text-cyan-100 ring-1 ring-cyan-300/30 shadow-lg shadow-cyan-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-admin-icon name="users" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">Foydalanuvchilar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': usersOpen }" />
                            </button>

                            <div x-show="usersOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($userNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-cyan-300/15 text-cyan-100' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <button type="button" @click="teachersOpen = ! teachersOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $teachersOpen ? 'bg-cyan-400/15 text-cyan-100 ring-1 ring-cyan-300/30 shadow-lg shadow-cyan-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-admin-icon name="teacher" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">O'qituvchilar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': teachersOpen }" />
                            </button>

                            <div x-show="teachersOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($teacherNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-cyan-300/15 text-cyan-100' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <button type="button" @click="studentsOpen = ! studentsOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $studentsOpen ? 'bg-cyan-400/15 text-cyan-100 ring-1 ring-cyan-300/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-admin-icon name="student" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">Talabalar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': studentsOpen }" />
                            </button>

                            <div x-show="studentsOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($studentNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-cyan-300/15 text-cyan-100' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @foreach ($mainNav as $item)
                            @continue(in_array($item['key'], ['dashboard', 'students'], true))
                            <a href="{{ $item['url'] }}" class="flex items-center gap-5 rounded-lg px-5 py-4 text-xl font-semibold transition {{ $active === $item['key'] ? 'bg-cyan-400/15 text-cyan-100 ring-1 ring-cyan-300/30 shadow-lg shadow-cyan-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-admin-icon :name="$item['icon']" class="h-7 w-7 shrink-0" />
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    <div class="mt-auto border-t border-white/10 pt-5">
                        <button type="button" class="flex w-full items-center gap-4 rounded-lg px-3 py-3 text-lg font-medium text-slate-200 hover:bg-white/10">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20">
                                <x-admin-icon name="chevron-left" class="h-5 w-5" />
                            </span>
                            Menyuni yashirish
                        </button>
                    </div>
                </aside>

                <main class="min-w-0">
                    <header class="flex flex-col gap-4 border-b border-cyan-400/10 bg-[#0b1728]/95 px-6 py-5 shadow-sm shadow-black/30 xl:flex-row xl:items-center xl:justify-between xl:px-11">
                        <div>
                            <h1 class="text-3xl font-extrabold text-slate-50">{{ $title }}</h1>
                            @if ($subtitle)
                                <p class="mt-2 text-lg font-medium text-slate-400">{{ $subtitle }}</p>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col gap-4 xl:max-w-5xl xl:flex-row xl:items-center xl:justify-end">
                            <div class="relative w-full xl:max-w-[565px]">
                                <x-admin-icon name="search" class="pointer-events-none absolute left-5 top-1/2 h-6 w-6 -translate-y-1/2 text-slate-500" />
                                <input type="search" placeholder="Qidirish..." class="h-14 w-full rounded-lg border-cyan-400/10 bg-[#07111f] pl-14 pr-4 text-lg text-slate-100 shadow-sm placeholder:text-slate-500 focus:border-cyan-400 focus:ring-cyan-400">
                            </div>

                            <div class="flex items-center justify-between gap-5">
                                <button type="button" class="relative flex h-12 w-12 items-center justify-center rounded-full text-slate-300 hover:bg-white/10">
                                    <x-admin-icon name="bell" class="h-7 w-7" />
                                    <span class="absolute right-1 top-0 flex h-6 w-6 items-center justify-center rounded-full bg-rose-500 text-xs font-bold text-white">3</span>
                                </button>

                                <div class="flex items-center gap-4">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-cyan-300 to-blue-500 text-xl font-extrabold text-[#06101d] ring-4 ring-cyan-300/10">
                                        A
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-slate-100">{{ auth()->user()->name ?? 'Admin' }}</div>
                                        <div class="text-base text-slate-400">CoreLab operator</div>
                                    </div>
                                    <x-admin-icon name="chevron-down" class="h-5 w-5 text-slate-500" />
                                </div>
                            </div>
                        </div>
                    </header>

                    <section class="px-6 py-6 xl:px-9">
                        {{ $slot }}

                        <footer class="flex flex-col gap-3 py-6 text-sm font-medium text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                            <span>© 2026 DasturLab Control Center</span>
                            <span class="flex gap-8">
                                <a href="#" class="hover:text-slate-700">Yordam</a>
                                <a href="#" class="hover:text-slate-700">Maxfiylik</a>
                            </span>
                        </footer>
                    </section>
                </main>
            </div>
        </div>
    </body>
</html>

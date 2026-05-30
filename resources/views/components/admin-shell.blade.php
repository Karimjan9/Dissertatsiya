@props([
    'title',
    'subtitle' => null,
    'active' => 'dashboard',
])

@php
    $usersOpen = in_array($active, ['users', 'users-create', 'users-risk', 'users-audit'], true);
    $teachersOpen = in_array($active, ['teachers', 'teachers-intelligence', 'teachers-intervention'], true);
    $studentsOpen = in_array($active, ['students'], true);
    $mainNav = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'url' => route('admin.dashboard')],
        ['key' => 'students', 'label' => 'Talabalar', 'icon' => 'student', 'url' => route('admin.students.index')],
        ['key' => 'groups', 'label' => 'Guruhlar', 'icon' => 'group', 'url' => route('admin.groups.index')],
        ['key' => 'courses', 'label' => 'Kurslar', 'icon' => 'book', 'url' => route('admin.courses.index')],
        ['key' => 'reports', 'label' => 'Hisobotlar', 'icon' => 'chart', 'url' => route('admin.reports.index')],
        ['key' => 'settings', 'label' => 'Sozlamalar', 'icon' => 'settings', 'url' => route('admin.settings.index')],
    ];

    $userNav = [
        ['key' => 'users', 'label' => 'Barcha foydalanuvchilar', 'url' => route('admin.users.index')],
        ['key' => 'users-risk', 'label' => 'Xavf ostidagi foydalanuvchilar', 'url' => route('admin.users.risk')],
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
        <title>{{ $title }} - Edu Platform Admin Panel</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#f7fbff] text-[#101a36]">
            <div class="grid min-h-screen lg:grid-cols-[316px_minmax(0,1fr)]">
                <aside class="flex flex-col bg-[#071d33] px-4 py-6 text-white shadow-2xl lg:min-h-screen">
                    <div class="flex items-center gap-3 px-2">
                        <x-admin-icon name="logo" class="h-14 w-14 text-[#18a7ff]" />
                        <div>
                            <div class="text-2xl font-extrabold leading-7"><span class="text-[#1683f7]">Edu</span> Platform</div>
                            <div class="text-lg font-medium text-blue-100">Admin Panel</div>
                        </div>
                    </div>

                    <nav class="mt-12 space-y-3" x-data="{ usersOpen: @js($usersOpen), teachersOpen: @js($teachersOpen), studentsOpen: @js($studentsOpen) }">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-5 rounded-lg px-5 py-4 text-xl font-semibold transition {{ $active === 'dashboard' ? 'bg-[#1683f7] text-white shadow-lg shadow-blue-950/30' : 'text-slate-100 hover:bg-white/10' }}">
                            <x-admin-icon name="home" class="h-7 w-7 shrink-0" />
                            <span>Dashboard</span>
                        </a>

                        <div>
                            <button type="button" @click="usersOpen = ! usersOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $usersOpen ? 'bg-[#1683f7] text-white shadow-lg shadow-blue-950/30' : 'text-slate-100 hover:bg-white/10' }}">
                                <x-admin-icon name="users" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">Foydalanuvchilar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': usersOpen }" />
                            </button>

                            <div x-show="usersOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($userNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <button type="button" @click="teachersOpen = ! teachersOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $teachersOpen ? 'bg-[#1683f7] text-white shadow-lg shadow-blue-950/30' : 'text-slate-100 hover:bg-white/10' }}">
                                <x-admin-icon name="teacher" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">O'qituvchilar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': teachersOpen }" />
                            </button>

                            <div x-show="teachersOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($teacherNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <button type="button" @click="studentsOpen = ! studentsOpen" class="flex w-full items-center gap-5 rounded-lg px-5 py-4 text-left text-xl font-semibold transition {{ $studentsOpen ? 'bg-[#1683f7] text-white shadow-lg shadow-blue-950/30' : 'text-slate-100 hover:bg-white/10' }}">
                                <x-admin-icon name="student" class="h-7 w-7 shrink-0" />
                                <span class="min-w-0 flex-1">Talabalar</span>
                                <x-admin-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="{ 'rotate-180': studentsOpen }" />
                            </button>

                            <div x-show="studentsOpen" x-transition class="mt-2 space-y-2 pl-10">
                                @foreach ($studentNav as $item)
                                    <a href="{{ $item['url'] }}" class="block rounded-lg px-4 py-3 text-base font-semibold transition {{ $active === $item['key'] ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @foreach ($mainNav as $item)
                            @continue(in_array($item['key'], ['dashboard', 'students'], true))
                            <a href="{{ $item['url'] }}" class="flex items-center gap-5 rounded-lg px-5 py-4 text-xl font-semibold transition {{ $active === $item['key'] ? 'bg-[#1683f7] text-white shadow-lg shadow-blue-950/30' : 'text-slate-100 hover:bg-white/10' }}">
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
                    <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 shadow-sm xl:flex-row xl:items-center xl:justify-between xl:px-11">
                        <div>
                            <h1 class="text-3xl font-extrabold text-[#101a36]">{{ $title }}</h1>
                            @if ($subtitle)
                                <p class="mt-2 text-lg font-medium text-[#506386]">{{ $subtitle }}</p>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col gap-4 xl:max-w-5xl xl:flex-row xl:items-center xl:justify-end">
                            <div class="relative w-full xl:max-w-[565px]">
                                <x-admin-icon name="search" class="pointer-events-none absolute left-5 top-1/2 h-6 w-6 -translate-y-1/2 text-slate-500" />
                                <input type="search" placeholder="Qidirish..." class="h-14 w-full rounded-lg border-slate-200 bg-white pl-14 pr-4 text-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="flex items-center justify-between gap-5">
                                <button type="button" class="relative flex h-12 w-12 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100">
                                    <x-admin-icon name="bell" class="h-7 w-7" />
                                    <span class="absolute right-1 top-0 flex h-6 w-6 items-center justify-center rounded-full bg-rose-500 text-xs font-bold text-white">3</span>
                                </button>

                                <div class="flex items-center gap-4">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-xl font-extrabold text-[#0f2b46] ring-4 ring-blue-50">
                                        A
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-[#101a36]">{{ auth()->user()->name ?? 'Admin' }}</div>
                                        <div class="text-base text-slate-500">Administrator</div>
                                    </div>
                                    <x-admin-icon name="chevron-down" class="h-5 w-5 text-slate-500" />
                                </div>
                            </div>
                        </div>
                    </header>

                    <section class="px-6 py-6 xl:px-9">
                        {{ $slot }}

                        <footer class="flex flex-col gap-3 py-6 text-sm font-medium text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                            <span>© 2026 Edu Platform Admin Dashboard</span>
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

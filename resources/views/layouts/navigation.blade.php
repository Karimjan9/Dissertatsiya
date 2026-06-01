@php
    $user = Auth::user();
    $initial = str($user?->name ?? 'U')->substr(0, 1)->upper();
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 shadow-sm shadow-slate-950/5 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3 rounded-lg dl-focus-ring">
                    <x-application-logo class="block h-9 w-auto fill-current text-slate-950" />
                    <span class="hidden text-base font-black text-slate-950 sm:inline">DasturLab</span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if ($user->hasAnyRole([\App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN]))
                        <x-nav-link :href="route('corelab.dashboard')" :active="request()->routeIs('corelab.*') || request()->routeIs('admin.*')">
                            CoreLab
                        </x-nav-link>
                        <x-nav-link :href="route('insightlab.dashboard')" :active="request()->routeIs('insightlab.*')">
                            InsightLab
                        </x-nav-link>
                    @endif

                    @if ($user->hasAnyRole([\App\Models\Role::TEACHER, \App\Models\Role::SUPER_ADMIN]))
                        <x-nav-link :href="route('teacher.dashboard')" :active="request()->routeIs('teacher.dashboard') || request()->routeIs('teacher.courses.*') || request()->routeIs('teacher.lessons.*')">
                            EduLab
                        </x-nav-link>
                        <x-nav-link :href="route('codelab.tasks.index')" :active="request()->routeIs('codelab.*') || request()->routeIs('teacher.judgelab.*') || request()->routeIs('teacher.tasks.*')">
                            CodeLab
                        </x-nav-link>
                        @unless ($user->hasAnyRole([\App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN]))
                            <x-nav-link :href="route('insightlab.dashboard')" :active="request()->routeIs('insightlab.*') || request()->routeIs('teacher.tests.*') || request()->routeIs('teacher.questions.*')">
                                InsightLab
                            </x-nav-link>
                        @endunless
                    @endif

                    @if ($user->hasRole(\App\Models\Role::STUDENT))
                        <x-nav-link :href="route('learnlab.dashboard')" :active="request()->routeIs('learnlab.*') || request()->routeIs('student.dashboard') || request()->routeIs('student.courses.*') || request()->routeIs('student.lessons.*')">
                            LearnLab
                        </x-nav-link>
                        <x-nav-link :href="route('codelab.tasks.index')" :active="request()->routeIs('codelab.*') || request()->routeIs('student.code-lab') || request()->routeIs('student.tasks.*')">
                            CodeLab
                        </x-nav-link>
                        <x-nav-link :href="route('codelab.submissions.index')" :active="request()->routeIs('student.submissions.*')">
                            Submissionlar
                        </x-nav-link>
                        <x-nav-link :href="route('student.tests.index')" :active="request()->routeIs('student.tests.*') || request()->routeIs('student.test-results')">
                            TestLab
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <div class="text-right">
                    <div class="text-sm font-black text-slate-950">{{ $user->name }}</div>
                    <div class="text-xs font-semibold text-slate-500">{{ $user->login ?? $user->email }}</div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-950 text-sm font-black text-white shadow-sm shadow-slate-950/20 transition hover:bg-slate-800 dl-focus-ring">
                            {{ $initial }}
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 dl-focus-ring">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-slate-200/70 bg-white/95 px-4 py-4 shadow-lg shadow-slate-950/5 md:hidden">
        <div class="space-y-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if ($user->hasAnyRole([\App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN]))
                <x-responsive-nav-link :href="route('corelab.dashboard')" :active="request()->routeIs('corelab.*') || request()->routeIs('admin.*')">
                    CoreLab
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('insightlab.dashboard')" :active="request()->routeIs('insightlab.*')">
                    InsightLab
                </x-responsive-nav-link>
            @endif

            @if ($user->hasAnyRole([\App\Models\Role::TEACHER, \App\Models\Role::SUPER_ADMIN]))
                <x-responsive-nav-link :href="route('teacher.dashboard')" :active="request()->routeIs('teacher.dashboard') || request()->routeIs('teacher.courses.*') || request()->routeIs('teacher.lessons.*')">
                    EduLab
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('codelab.tasks.index')" :active="request()->routeIs('codelab.*') || request()->routeIs('teacher.judgelab.*') || request()->routeIs('teacher.tasks.*')">
                    CodeLab
                </x-responsive-nav-link>
                @unless ($user->hasAnyRole([\App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN]))
                    <x-responsive-nav-link :href="route('insightlab.dashboard')" :active="request()->routeIs('insightlab.*') || request()->routeIs('teacher.tests.*') || request()->routeIs('teacher.questions.*')">
                        InsightLab
                    </x-responsive-nav-link>
                @endunless
            @endif

            @if ($user->hasRole(\App\Models\Role::STUDENT))
                <x-responsive-nav-link :href="route('learnlab.dashboard')" :active="request()->routeIs('learnlab.*') || request()->routeIs('student.dashboard') || request()->routeIs('student.courses.*') || request()->routeIs('student.lessons.*')">
                    LearnLab
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('codelab.tasks.index')" :active="request()->routeIs('codelab.*') || request()->routeIs('student.code-lab') || request()->routeIs('student.tasks.*')">
                    CodeLab
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('codelab.submissions.index')" :active="request()->routeIs('student.submissions.*')">
                    Submissionlar
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('student.tests.index')" :active="request()->routeIs('student.tests.*') || request()->routeIs('student.test-results')">
                    TestLab
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="mt-4 border-t border-slate-200 pt-4">
            <div class="flex items-center gap-3 px-1">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-950 text-sm font-black text-white">{{ $initial }}</div>
                <div>
                    <div class="text-sm font-black text-slate-950">{{ $user->name }}</div>
                    <div class="text-xs font-semibold text-slate-500">{{ $user->login ?? $user->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-2">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

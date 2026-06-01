<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'DasturLab') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/insightlab-favicon.svg') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-slate-950 antialiased">
        <main class="relative min-h-screen overflow-hidden bg-[linear-gradient(135deg,#ffffff_0%,#f8fbff_44%,#eef8f6_100%)]">
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-[radial-gradient(120%_80%_at_50%_100%,rgba(99,102,241,0.12),transparent_62%)]"></div>

            <header class="relative z-20 mx-auto flex max-w-[1760px] items-center justify-between px-6 py-6 sm:px-10 lg:px-20">
                <a href="{{ url('/') }}" class="flex items-center rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">
                    <img src="{{ asset('images/insightlab-logo.svg') }}" alt="InsightLab" class="h-12 w-auto">
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-6 text-base font-bold text-slate-900 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-6 text-base font-bold text-slate-900 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center rounded-lg bg-indigo-600 px-7 text-base font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <section class="relative z-10 mx-auto grid min-h-[calc(100vh-96px)] max-w-[1760px] items-center gap-10 px-6 pb-10 pt-4 sm:px-10 lg:grid-cols-[0.86fr_1.14fr] lg:px-20 lg:pb-16">
                <div class="relative z-10 max-w-3xl">
                    <h1 class="max-w-3xl text-5xl font-black leading-[1.05] tracking-normal text-slate-950 sm:text-6xl lg:text-7xl xl:text-8xl">
                        <span class="block bg-gradient-to-r from-indigo-600 via-blue-600 to-teal-500 bg-clip-text text-transparent">AI-powered</span>
                        <span class="block">test creation</span>
                        <span class="block">for education</span>
                    </h1>

                    <p class="mt-8 max-w-2xl text-xl font-medium leading-8 text-slate-600 sm:text-2xl sm:leading-9">
                        O'qituvchi uchun tezkor test yaratish, tahrirlash va tahlil qilish platformasi.
                    </p>

                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="{{ Route::has('register') ? route('register') : route('login') }}" class="inline-flex h-14 items-center justify-center rounded-lg bg-indigo-600 px-7 text-base font-black text-white shadow-xl shadow-indigo-200 transition hover:bg-indigo-700">
                            Start creating
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex h-14 items-center justify-center rounded-lg border border-slate-200 bg-white px-7 text-base font-black text-slate-900 shadow-sm transition hover:border-teal-200 hover:bg-teal-50">
                            Teacher login
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <div class="inline-flex h-14 items-center gap-3 rounded-lg border border-slate-200 bg-white px-5 text-base font-bold text-slate-700 shadow-lg shadow-slate-200/60">
                            <img src="{{ asset('images/icon-ai-draft.svg') }}" alt="" class="h-7 w-7">
                            AI Draft
                        </div>
                        <div class="inline-flex h-14 items-center gap-3 rounded-lg border border-slate-200 bg-white px-5 text-base font-bold text-slate-700 shadow-lg shadow-slate-200/60">
                            <img src="{{ asset('images/icon-teacher-review.svg') }}" alt="" class="h-7 w-7">
                            Teacher Review
                        </div>
                        <div class="inline-flex h-14 items-center gap-3 rounded-lg border border-slate-200 bg-white px-5 text-base font-bold text-slate-700 shadow-lg shadow-slate-200/60">
                            <img src="{{ asset('images/icon-student-learning.svg') }}" alt="" class="h-7 w-7">
                            Student Learning
                        </div>
                    </div>
                </div>

                <div class="relative min-h-[420px] lg:min-h-[720px]">
                    <img src="{{ asset('images/insightlab-ai-hero.png') }}" alt="AI test generator education illustration" class="absolute inset-0 h-full w-full object-contain object-center drop-shadow-2xl lg:object-right">
                </div>
            </section>
        </main>
    </body>
</html>

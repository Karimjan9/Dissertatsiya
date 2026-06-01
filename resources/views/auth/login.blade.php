<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Tizimga kirish - {{ config('app.name', 'InsightLab') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/insightlab-favicon.svg') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-950 antialiased">
        <main class="min-h-screen overflow-hidden bg-[linear-gradient(135deg,#ffffff_0%,#f4f7ff_46%,#f2f7ff_100%)]">
            <div class="grid min-h-screen lg:grid-cols-[1.04fr_0.96fr]">
                <section class="relative hidden min-h-screen flex-col justify-between overflow-hidden px-10 py-8 lg:flex xl:px-16">
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_35%_30%,rgba(79,70,229,0.12),transparent_36%),radial-gradient(circle_at_78%_62%,rgba(20,184,166,0.12),transparent_34%)]"></div>

                    <div class="relative z-10">
                        <a href="{{ url('/') }}" class="inline-flex rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">
                            <img src="{{ asset('images/insightlab-logo.svg') }}" alt="InsightLab" class="h-12 w-auto">
                        </a>

                        <div class="mt-12 max-w-4xl">
                            <h1 class="text-5xl font-black leading-[1.06] tracking-normal text-slate-950 xl:text-6xl">
                                <span class="bg-gradient-to-r from-indigo-600 via-blue-600 to-violet-500 bg-clip-text text-transparent">AI orqali</span>
                                ta'lim va dasturlash fanini o'rganish -
                                yangicha uslub
                            </h1>

                            <p class="mt-6 max-w-3xl text-lg font-medium leading-8 text-slate-600">
                                O'qituvchilar va o'quvchilar AI yordamida dasturlashni o'rganadi, testlar yaratadi va natijalarni tahlil qilib, bilimlarni yanada yaxshilaydi.
                            </p>
                        </div>
                    </div>

                    <div class="relative z-10 mt-6">
                        <img src="{{ asset('images/insightlab-login-hero.png') }}" alt="AI orqali ta'lim va dasturlash" class="mx-auto w-full max-w-5xl drop-shadow-2xl">
                    </div>

                    <div class="relative z-10 grid gap-4 xl:grid-cols-3">
                        <div class="flex items-center gap-4 rounded-lg border border-slate-200 bg-white/90 p-4 shadow-xl shadow-indigo-100/70 backdrop-blur">
                            <img src="{{ asset('images/icon-ai-draft.svg') }}" alt="" class="h-12 w-12 shrink-0">
                            <div>
                                <div class="text-base font-black text-slate-950">AI bilan o'rganish</div>
                                <p class="mt-1 text-sm font-medium text-slate-500">Shaxsiy yondashuv va aqlli tavsiyalar</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-lg border border-slate-200 bg-white/90 p-4 shadow-xl shadow-indigo-100/70 backdrop-blur">
                            <img src="{{ asset('images/icon-student-learning.svg') }}" alt="" class="h-12 w-12 shrink-0">
                            <div>
                                <div class="text-base font-black text-slate-950">Dasturlash darslari</div>
                                <p class="mt-1 text-sm font-medium text-slate-500">Amaliy misollar va loyihalar bilan</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-lg border border-slate-200 bg-white/90 p-4 shadow-xl shadow-indigo-100/70 backdrop-blur">
                            <img src="{{ asset('images/icon-teacher-review.svg') }}" alt="" class="h-12 w-12 shrink-0">
                            <div>
                                <div class="text-base font-black text-slate-950">Test va tahlil</div>
                                <p class="mt-1 text-sm font-medium text-slate-500">Testlar yarating va natijalarni tahlil qiling</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="flex min-h-screen items-center justify-center px-5 py-8 sm:px-8 lg:px-10">
                    <div class="w-full max-w-xl rounded-[2rem] border border-slate-200 bg-white/92 p-6 shadow-2xl shadow-indigo-100/80 backdrop-blur-xl sm:p-10 xl:p-12">
                        <div class="mb-8 text-center">
                            <a href="{{ url('/') }}" class="inline-flex justify-center rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">
                                <img src="{{ asset('images/insightlab-logo.svg') }}" alt="InsightLab" class="h-12 w-auto">
                            </a>

                            <h2 class="mt-8 text-4xl font-black tracking-normal text-slate-950 sm:text-5xl">Tizimga kirish</h2>
                            <p class="mt-4 text-base font-medium text-slate-500">AI yordamida ta'lim va bilim tahlili platformasi</p>
                        </div>

                        <x-auth-session-status class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <div>
                                <label for="login" class="block text-base font-black text-slate-900">Login</label>
                                <div class="relative mt-2">
                                    <img src="{{ asset('images/icon-login-user.svg') }}" alt="" class="pointer-events-none absolute left-4 top-1/2 h-6 w-6 -translate-y-1/2">
                                    <input
                                        id="login"
                                        name="login"
                                        type="text"
                                        value="{{ old('login') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="Loginingizni kiriting"
                                        class="block h-14 w-full rounded-lg border border-slate-300 bg-white pl-14 pr-4 text-base font-semibold text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                </div>
                                <x-input-error :messages="$errors->get('login')" class="mt-2" />
                            </div>

                            <div>
                                <label for="password" class="block text-base font-black text-slate-900">Parol</label>
                                <div class="relative mt-2">
                                    <img src="{{ asset('images/icon-login-lock.svg') }}" alt="" class="pointer-events-none absolute left-4 top-1/2 h-6 w-6 -translate-y-1/2">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Parolingizni kiriting"
                                        class="block h-14 w-full rounded-lg border border-slate-300 bg-white pl-14 pr-4 text-base font-semibold text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="flex flex-col gap-3 text-sm font-semibold text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                                <label for="remember_me" class="inline-flex items-center gap-3">
                                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                    Eslab qolish
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="font-bold text-indigo-600 transition hover:text-indigo-800">
                                        Parolni unutdingizmi?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="flex h-14 w-full items-center justify-center gap-3 rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-6 text-base font-black text-white shadow-xl shadow-indigo-200 transition hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">
                                <span>Kirish</span>
                                <span aria-hidden="true">-></span>
                            </button>
                        </form>

                        @if (Route::has('register'))
                            <div class="my-8 flex items-center gap-4">
                                <div class="h-px flex-1 bg-slate-200"></div>
                                <span class="text-sm font-black text-slate-400">YOKI</span>
                                <div class="h-px flex-1 bg-slate-200"></div>
                            </div>

                            <a href="{{ route('register') }}" class="flex h-14 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-6 text-base font-black text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-50">
                                Ro'yxatdan o'tish
                            </a>
                        @endif

                        <div class="mt-8 flex items-center justify-center gap-3 text-sm font-semibold text-slate-500">
                            <img src="{{ asset('images/icon-login-shield.svg') }}" alt="" class="h-6 w-6">
                            Xavfsiz va zamonaviy ta'lim muhiti
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>

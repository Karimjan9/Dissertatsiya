@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'ring' => 'ring-blue-100'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'ring' => 'ring-emerald-100'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'ring' => 'ring-orange-100'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'ring' => 'ring-rose-100'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'soft' => 'bg-violet-50', 'ring' => 'ring-violet-100'],
    ];

    $loadTone = fn (int $score): string => $score >= 91 ? 'bg-rose-500' : ($score >= 71 ? 'bg-orange-500' : ($score >= 41 ? 'bg-emerald-500' : 'bg-blue-500'));
    $loadText = fn (int $score): string => $score >= 91 ? 'text-rose-600' : ($score >= 71 ? 'text-orange-600' : ($score >= 41 ? 'text-emerald-600' : 'text-blue-600'));
    $heatmapTone = [
        'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-100',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-100',
    ];
    $maxWorkload = max(collect($workloadDistribution)->max('value'), 1);
    $maxResponse = max(collect($responseBuckets)->max('value'), 1);
    $maxSla = max(collect($slaPipeline)->max('value'), 1);
@endphp

<x-admin-shell title="Teacher Performance & Workload Intelligence" subtitle="O'qituvchilar yuklamasi, samaradorligi va sifat signallarini monitoring qilish" active="teachers-intelligence">
    <div x-data="{ loadModal: null }" class="space-y-5">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
            @foreach ($intelligenceStats as $stat)
                @php
                    $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                    $isDown = $stat['direction'] === 'down';
                    $isOrange = $stat['direction'] === 'up-orange';
                @endphp
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-center gap-5">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }} ring-8 {{ $tone['ring'] }}/50">
                            <x-admin-icon :name="$stat['icon']" class="h-9 w-9" />
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-extrabold text-[#405987]">{{ $stat['label'] }}</div>
                            <div class="mt-3 flex items-end gap-2 text-3xl font-extrabold leading-none text-[#101a36]">
                                {{ is_float($stat['value']) ? number_format($stat['value'], 1) : number_format($stat['value']) }}
                                @if ($stat['suffix'])
                                    <span class="pb-1 text-lg">{{ $stat['suffix'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center gap-4 text-sm">
                        <span class="inline-flex items-center gap-2 font-extrabold {{ $isDown ? 'text-emerald-600' : ($isOrange ? 'text-orange-600' : 'text-emerald-600') }}">
                            <x-admin-icon :name="$isDown ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                            {{ $stat['trend'] }}
                        </span>
                        <span class="font-semibold text-[#7183a6]">o'tgan oyga nisbatan</span>
                    </div>
                </section>
            @endforeach
        </div>

        <div class="grid gap-5 2xl:grid-cols-[minmax(0,1fr)_360px]">
            <main class="min-w-0 space-y-5">
                <div class="grid gap-5 xl:grid-cols-[1.1fr_.9fr]">
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-xl font-extrabold text-[#101a36]">Teacher Load Meter</h2>
                            <a href="{{ route('admin.teachers.intervention') }}" class="inline-flex h-10 items-center gap-2 rounded-lg border border-slate-200 px-4 text-sm font-extrabold text-[#405987] hover:bg-slate-50">
                                Intervention
                                <x-admin-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>

                        <div class="mt-5 space-y-4">
                            @foreach ($loadMeters as $teacher)
                                <article class="rounded-lg border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-slate-50/70">
                                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center">
                                        <div class="flex min-w-0 flex-1 items-center gap-4">
                                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-sm font-extrabold text-[#0f2b46] ring-4 ring-blue-50">{{ $teacher['initials'] }}</span>
                                            <div class="min-w-0">
                                                <h3 class="truncate text-lg font-extrabold text-[#101a36]">{{ $teacher['name'] }}</h3>
                                                <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm font-semibold text-[#52688d]">
                                                    <span>{{ $teacher['direction'] }}</span>
                                                    <span>{{ $teacher['groups'] }} guruh</span>
                                                    <span>{{ $teacher['students'] }} talaba</span>
                                                    <span>{{ $teacher['unchecked'] }} pending</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-full xl:w-72">
                                            <div class="mb-2 flex items-center justify-between text-sm">
                                                <span class="font-extrabold {{ $loadText($teacher['load_score']) }}">{{ $teacher['load_label'] }}</span>
                                                <span class="font-extrabold text-[#17213c]">{{ $teacher['load_score'] }}%</span>
                                            </div>
                                            <div class="h-3 rounded-full bg-slate-200">
                                                <div class="h-3 rounded-full {{ $loadTone($teacher['load_score']) }}" style="width: {{ $teacher['load_score'] }}%"></div>
                                            </div>
                                        </div>
                                        <button type="button" @click="loadModal = @js($teacher)" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-200 px-4 text-sm font-extrabold text-[#405987] hover:bg-white xl:w-28">
                                            Sabab
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Teacher Quality Score</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($performanceRows as $teacher)
                                <div class="flex items-center gap-4 rounded-lg border border-slate-200 p-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-50 to-blue-100 text-xs font-extrabold text-[#0f2b46]">{{ $teacher['initials'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-3">
                                            <h3 class="truncate font-extrabold text-[#101a36]">{{ $teacher['name'] }}</h3>
                                            <span class="text-lg font-extrabold text-emerald-600">{{ $teacher['quality_score'] }}/100</span>
                                        </div>
                                        <div class="mt-2 h-2 rounded-full bg-slate-200">
                                            <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $teacher['quality_score'] }}%"></div>
                                        </div>
                                        <div class="mt-2 text-xs font-semibold text-[#52688d]">{{ $teacher['course'] }} / {{ $teacher['response_hours'] }} soat javob</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="grid gap-5 xl:grid-cols-3">
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Yuklama taqsimoti</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($workloadDistribution as $item)
                                <div>
                                    <div class="mb-2 flex items-center justify-between text-sm font-extrabold text-[#405987]">
                                        <span>{{ $item['label'] }}</span>
                                        <span>{{ $item['value'] }}</span>
                                    </div>
                                    <div class="h-3 rounded-full bg-slate-200">
                                        <div class="h-3 rounded-full" style="width: {{ ($item['value'] / $maxWorkload) * 100 }}%; background-color: {{ $item['color'] }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Javob vaqti</h2>
                        <div class="mt-5 grid h-52 grid-cols-4 items-end gap-4 border-b border-slate-200 px-2">
                            @foreach ($responseBuckets as $bucket)
                                <div class="flex h-full flex-col items-center justify-end gap-2">
                                    <span class="text-sm font-extrabold text-[#101a36]">{{ $bucket['value'] }}</span>
                                    <div class="w-10 rounded-t-lg" style="height: {{ max(28, ($bucket['value'] / $maxResponse) * 150) }}px; background-color: {{ $bucket['color'] }}"></div>
                                    <span class="h-9 text-center text-xs font-semibold leading-4 text-[#52688d]">{{ $bucket['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Feedback Heatmap</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach ($feedbackHeatmap as $item)
                                <div class="grid grid-cols-[minmax(0,1fr)_74px_112px] items-center gap-3 rounded-lg border border-slate-200 p-3">
                                    <span class="truncate text-sm font-extrabold text-[#243858]">{{ $item['metric'] }}</span>
                                    <span class="text-right text-lg font-extrabold text-[#101a36]">{{ $item['value'] }}%</span>
                                    <span class="rounded-lg px-3 py-2 text-center text-xs font-extrabold ring-1 {{ $heatmapTone[$item['tone']] ?? $heatmapTone['blue'] }}">{{ $item['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="grid gap-5 xl:grid-cols-[1fr_1fr]">
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Silent Group Detector</h2>
                        <div class="mt-5 space-y-3">
                            @foreach ($silentReports as $report)
                                <article class="rounded-lg border border-slate-200 p-4">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-lg font-extrabold text-[#101a36]">{{ $report['group'] }}</h3>
                                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm font-semibold text-[#52688d]">
                                                <span>Savollar: {{ $report['questions'] }}</span>
                                                <span>Topshiriq: {{ $report['submissions'] }}</span>
                                                <span>Dars ko'rish: {{ $report['views'] }}%</span>
                                                <span>Javoblar: {{ $report['answers'] }}</span>
                                            </div>
                                        </div>
                                        <span class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-extrabold text-rose-700 ring-1 ring-rose-100">{{ $report['status'] }}</span>
                                    </div>
                                    <div class="mt-4 flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-3 py-2 text-sm font-extrabold text-[#405987]">
                                        <span>{{ $report['recommendation'] }}</span>
                                        <x-admin-icon name="arrow-right" class="h-4 w-4" />
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Lesson Clarity Detector</h2>
                        <div class="mt-5 space-y-3">
                            @foreach ($clarityReports as $report)
                                <article class="rounded-lg border border-slate-200 p-4">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-lg font-extrabold text-[#101a36]">{{ $report['topic'] }}</h3>
                                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm font-semibold text-[#52688d]">
                                                <span>Natija pasayishi: {{ $report['score_drop'] }}%</span>
                                                <span>Qayta ko'rish: {{ $report['repeat_views'] }}%</span>
                                                <span>Savollar: {{ $report['questions'] }}</span>
                                            </div>
                                        </div>
                                        <x-admin-icon name="warning" class="h-6 w-6 shrink-0 text-orange-500" />
                                    </div>
                                    <div class="mt-4 flex items-center justify-between gap-3 rounded-lg bg-orange-50 px-3 py-2 text-sm font-extrabold text-orange-700">
                                        <span>{{ $report['recommendation'] }}</span>
                                        <x-admin-icon name="lightbulb" class="h-4 w-4" />
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="grid gap-5 xl:grid-cols-[.9fr_1.1fr]">
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Assignment Review SLA</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($slaPipeline as $item)
                                <div class="grid grid-cols-[120px_minmax(0,1fr)_44px] items-center gap-3">
                                    <span class="text-sm font-extrabold text-[#405987]">{{ $item['label'] }}</span>
                                    <span class="h-3 rounded-full bg-slate-200">
                                        <span class="block h-3 rounded-full" style="width: {{ ($item['value'] / $maxSla) * 100 }}%; background-color: {{ $item['color'] }}"></span>
                                    </span>
                                    <span class="text-right text-sm font-extrabold text-[#101a36]">{{ $item['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                        <h2 class="text-xl font-extrabold text-[#101a36]">Fair Group Redistribution</h2>
                        <div class="mt-5 grid gap-4 md:grid-cols-[1fr_auto_1fr] md:items-center">
                            <div class="rounded-lg border border-rose-200 bg-rose-50 p-4">
                                <div class="text-sm font-extrabold text-rose-700">Yuklama yuqori</div>
                                <div class="mt-2 text-lg font-extrabold text-[#101a36]">{{ $redistribution['from']['name'] }}</div>
                                <div class="mt-3 h-2 rounded-full bg-rose-100">
                                    <div class="h-2 rounded-full bg-rose-500" style="width: {{ $redistribution['from']['load_score'] }}%"></div>
                                </div>
                                <div class="mt-2 text-sm font-bold text-rose-700">{{ $redistribution['from']['load_score'] }}% -> {{ $redistribution['expected_from'] }}%</div>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#1683f7] text-white shadow-lg shadow-blue-200">
                                <x-admin-icon name="arrow-right" class="h-5 w-5" />
                            </div>
                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                                <div class="text-sm font-extrabold text-emerald-700">Zaxira bor</div>
                                <div class="mt-2 text-lg font-extrabold text-[#101a36]">{{ $redistribution['to']['name'] }}</div>
                                <div class="mt-3 h-2 rounded-full bg-emerald-100">
                                    <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $redistribution['to']['load_score'] }}%"></div>
                                </div>
                                <div class="mt-2 text-sm font-bold text-emerald-700">{{ $redistribution['to']['load_score'] }}% -> {{ $redistribution['expected_to'] }}%</div>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-col gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="text-sm font-extrabold text-[#52688d]">Tavsiya qilinayotgan guruh</div>
                                <div class="mt-1 text-lg font-extrabold text-[#101a36]">{{ $redistribution['group'] }}</div>
                            </div>
                            <button type="button" class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[#1683f7] px-5 text-sm font-extrabold text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                                <x-admin-icon name="refresh" class="h-5 w-5" />
                                Qayta taqsimlash
                            </button>
                        </div>
                    </section>
                </div>
            </main>

            <aside class="space-y-5">
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                    <h2 class="text-xl font-extrabold text-[#101a36]">Burnout Predictor</h2>
                    <div class="mt-5 space-y-4">
                        @foreach ($burnoutRows as $teacher)
                            <article class="rounded-lg border border-slate-200 p-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-rose-50 to-orange-100 text-xs font-extrabold text-[#0f2b46]">{{ $teacher['initials'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="truncate font-extrabold text-[#101a36]">{{ $teacher['name'] }}</h3>
                                        <p class="text-xs font-semibold text-[#52688d]">{{ $teacher['unchecked'] }} pending / {{ $teacher['response_hours'] }} soat</p>
                                    </div>
                                    <span class="text-lg font-extrabold {{ $loadText($teacher['burnout_score']) }}">{{ $teacher['burnout_score'] }}%</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-slate-200">
                                    <div class="h-2 rounded-full {{ $loadTone($teacher['burnout_score']) }}" style="width: {{ $teacher['burnout_score'] }}%"></div>
                                </div>
                                <div class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-sm font-extrabold text-[#405987]">Yordamchi mentor biriktirish</div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                    <h2 class="text-xl font-extrabold text-[#101a36]">Action Center</h2>
                    <div class="mt-5 space-y-3">
                        <button type="button" class="inline-flex h-12 w-full items-center justify-center gap-3 rounded-lg bg-[#1683f7] px-4 text-sm font-extrabold text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                            <x-admin-icon name="send" class="h-5 w-5" />
                            Ogohlantirish yuborish
                        </button>
                        <button type="button" class="inline-flex h-12 w-full items-center justify-center gap-3 rounded-lg bg-emerald-500 px-4 text-sm font-extrabold text-white shadow-sm shadow-emerald-200 hover:bg-emerald-600">
                            <x-admin-icon name="user-plus" class="h-5 w-5" />
                            Mentor biriktirish
                        </button>
                        <button type="button" class="inline-flex h-12 w-full items-center justify-center gap-3 rounded-lg bg-violet-600 px-4 text-sm font-extrabold text-white shadow-sm shadow-violet-200 hover:bg-violet-700">
                            <x-admin-icon name="video" class="h-5 w-5" />
                            Live sessiya
                        </button>
                        <button type="button" class="inline-flex h-12 w-full items-center justify-center gap-3 rounded-lg border border-slate-200 bg-white px-4 text-sm font-extrabold text-[#243858] hover:bg-slate-50">
                            <x-admin-icon name="download" class="h-5 w-5" />
                            Intelligence report
                        </button>
                    </div>
                </section>
            </aside>
        </div>

        <div x-cloak x-show="loadModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4" x-transition.opacity>
            <section @click.outside="loadModal = null" class="w-full max-w-2xl rounded-lg bg-white shadow-2xl" x-transition.scale>
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-5">
                    <div>
                        <h2 class="text-2xl font-extrabold text-[#101a36]" x-text="loadModal?.name"></h2>
                        <p class="mt-1 text-sm font-semibold text-[#52688d]">Yuklama tahlili va avtomatik tavsiya</p>
                    </div>
                    <button type="button" @click="loadModal = null" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <x-admin-icon name="ban" class="h-5 w-5" />
                    </button>
                </div>

                <div class="grid gap-5 px-6 py-5 md:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 p-4">
                        <h3 class="font-extrabold text-[#101a36]">Yuklama sabablari</h3>
                        <div class="mt-4 space-y-3 text-sm font-semibold text-[#405987]">
                            <div class="flex justify-between gap-3"><span>Guruhlar</span><strong x-text="`${loadModal?.groups ?? 0} ta`"></strong></div>
                            <div class="flex justify-between gap-3"><span>Talabalar</span><strong x-text="`${loadModal?.students ?? 0} nafar`"></strong></div>
                            <div class="flex justify-between gap-3"><span>Tekshirilmagan ishlar</span><strong x-text="`${loadModal?.unchecked ?? 0} ta`"></strong></div>
                            <div class="flex justify-between gap-3"><span>Javob vaqti</span><strong x-text="`${loadModal?.response_hours ?? 0} soat`"></strong></div>
                            <div class="flex justify-between gap-3"><span>Yuklama</span><strong x-text="`${loadModal?.load_score ?? 0}%`"></strong></div>
                        </div>
                    </div>
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <h3 class="font-extrabold text-[#101a36]">Tavsiya</h3>
                        <div class="mt-4 space-y-3 text-sm font-semibold text-[#405987]">
                            <div class="flex gap-2"><x-admin-icon name="arrow-right" class="h-4 w-4 shrink-0 text-blue-600" />1 ta guruhni qayta taqsimlash</div>
                            <div class="flex gap-2"><x-admin-icon name="arrow-right" class="h-4 w-4 shrink-0 text-blue-600" />Pending ishlarni navbatga qo'yish</div>
                            <div class="flex gap-2"><x-admin-icon name="arrow-right" class="h-4 w-4 shrink-0 text-blue-600" />Yordamchi mentor biriktirish</div>
                            <div class="flex gap-2"><x-admin-icon name="arrow-right" class="h-4 w-4 shrink-0 text-blue-600" />Silent guruhlar uchun live sessiya</div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" @click="loadModal = null" class="h-11 rounded-lg border border-slate-200 px-5 text-sm font-extrabold text-[#405987] hover:bg-slate-50">Yopish</button>
                    <button type="button" class="h-11 rounded-lg bg-[#1683f7] px-5 text-sm font-extrabold text-white shadow-sm shadow-blue-200 hover:bg-blue-700">Action yaratish</button>
                </div>
            </section>
        </div>
    </div>
</x-admin-shell>

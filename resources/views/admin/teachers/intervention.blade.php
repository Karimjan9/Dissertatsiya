@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'ring' => 'ring-blue-100'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'ring' => 'ring-emerald-100'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'ring' => 'ring-orange-100'],
        'amber' => ['icon' => 'text-amber-500', 'bg' => 'from-amber-50 to-orange-100', 'soft' => 'bg-amber-50', 'ring' => 'ring-amber-100'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'ring' => 'ring-rose-100'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'soft' => 'bg-violet-50', 'ring' => 'ring-violet-100'],
    ];

    $groupToneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'bar' => 'bg-rose-500'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'bar' => 'bg-orange-500'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'bar' => 'bg-rose-500'],
    ];

    $levelClasses = [
        'high' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200',
        'medium' => 'bg-orange-50 text-orange-700 ring-1 ring-orange-200',
    ];

    $actionToneMap = [
        'blue' => 'bg-[#0f73f6] text-white shadow-blue-200 hover:bg-blue-700',
        'green' => 'bg-emerald-500 text-white shadow-emerald-200 hover:bg-emerald-600',
        'violet' => 'bg-violet-600 text-white shadow-violet-200 hover:bg-violet-700',
        'white' => 'border border-slate-200 bg-white text-[#243858] hover:bg-slate-50',
    ];

    $maxRadar = max(collect($questionRadar)->max('value'), 1);
    $axisTop = max(15, (int) ceil($maxRadar / 3) * 3);
    $axisLabels = [$axisTop, (int) round($axisTop * .8), (int) round($axisTop * .6), (int) round($axisTop * .4), (int) round($axisTop * .2), 0];
    $slaTotalValue = max($slaTotal, 1);
    $gradientCursor = 0;
    $slaGradient = collect($slaStatus)->map(function (array $item) use (&$gradientCursor, $slaTotalValue): string {
        $start = $gradientCursor;
        $end = $gradientCursor + (($item['value'] / $slaTotalValue) * 100);
        $gradientCursor = $end;

        return $item['color'].' '.$start.'% '.$end.'%';
    })->implode(', ');
@endphp

<x-admin-shell title="Teacher Intervention Center" subtitle="Javobsiz savollar, SLA nazorati va dars sifati tahlili" active="teachers-intervention">
    <div class="grid gap-5 2xl:grid-cols-[minmax(0,1fr)_300px]">
        <div class="min-w-0">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                @foreach ($interventionStats as $stat)
                    @php
                        $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                        $isGoodDrop = $stat['direction'] === 'down';
                    @endphp
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="flex items-center gap-5">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }} ring-8 {{ $tone['ring'] }}/50">
                                <x-admin-icon :name="$stat['icon']" class="h-9 w-9" />
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-extrabold text-[#405987]">{{ $stat['label'] }}</div>
                                <div class="mt-3 flex items-end gap-2 text-3xl font-extrabold leading-none text-[#101a36]">
                                    {{ number_format($stat['value']) }}
                                    <span class="pb-1 text-xl">{{ $stat['suffix'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center gap-2 font-extrabold {{ $isGoodDrop ? 'text-emerald-600' : 'text-red-600' }}">
                                <x-admin-icon :name="$isGoodDrop ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                                {{ $stat['trend'] }}
                            </span>
                            <span class="font-semibold text-[#7183a6]">o'tgan oyga nisbatan</span>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="mt-5 grid gap-5 xl:grid-cols-[1.15fr_.95fr_.9fr]">
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="flex items-center gap-2 text-xl font-extrabold text-[#101a36]">
                            Javobsiz savollar radari
                            <x-admin-icon name="info" class="h-5 w-5 text-[#8aa0c2]" />
                        </h2>
                        <button type="button" class="inline-flex h-10 items-center gap-3 rounded-lg border border-slate-200 px-4 text-sm font-semibold text-[#405987] hover:bg-slate-50">
                            Oxirgi 7 kun
                            <x-admin-icon name="chevron-down" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="relative mt-5 h-64 pl-9 pr-3">
                        <div class="absolute bottom-10 left-0 top-0 flex flex-col justify-between text-sm font-semibold text-[#52688d]">
                            @foreach ($axisLabels as $label)
                                <span>{{ $label }}</span>
                            @endforeach
                        </div>
                        <div class="absolute bottom-10 left-9 right-3 top-0">
                            @foreach ([0, 1, 2, 3, 4] as $line)
                                <div class="absolute left-0 right-0 border-t border-slate-200" style="top: {{ $line * 20 }}%"></div>
                            @endforeach
                            <div class="absolute bottom-0 left-0 right-0 border-t border-slate-300"></div>
                            <div class="grid h-full grid-cols-5 items-end gap-6 px-1">
                                @foreach ($questionRadar as $item)
                                    @php $barHeight = max(34, ($item['value'] / $axisTop) * 190); @endphp
                                    <div class="flex h-full flex-col items-center justify-end gap-2">
                                        <span class="text-base font-extrabold text-[#17213c]">{{ $item['value'] }}</span>
                                        <div class="w-10 rounded-t-lg bg-gradient-to-b from-[#1683f7] to-[#0f6ce1] shadow-lg shadow-blue-200" style="height: {{ $barHeight }}px"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-9 right-3 grid grid-cols-5 gap-4 text-center text-sm font-semibold text-[#405987]">
                            @foreach ($questionRadar as $item)
                                <span class="truncate">{{ $item['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                    <h2 class="flex items-center gap-2 text-xl font-extrabold text-[#101a36]">
                        SLA holati
                        <x-admin-icon name="info" class="h-5 w-5 text-[#8aa0c2]" />
                    </h2>
                    <div class="mt-7 flex flex-col items-center gap-6 md:flex-row xl:flex-col 2xl:flex-row">
                        <div class="relative flex h-52 w-52 shrink-0 items-center justify-center rounded-full shadow-inner" style="background: conic-gradient({{ $slaGradient }});">
                            <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white shadow-inner">
                                <span class="text-4xl font-extrabold leading-none text-[#101a36]">{{ number_format($slaTotal) }}</span>
                                <span class="mt-2 text-sm font-semibold text-[#52688d]">jami ish</span>
                            </div>
                        </div>
                        <div class="w-full space-y-5">
                            @foreach ($slaStatus as $status)
                                @php $percent = ($status['value'] / $slaTotalValue) * 100; @endphp
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 h-4 w-4 rounded-full" style="background-color: {{ $status['color'] }}"></span>
                                    <div>
                                        <div class="text-base font-extrabold text-[#243858]">{{ $status['label'] }}</div>
                                        <div class="mt-1 text-sm font-semibold text-[#405987]">{{ number_format($status['value']) }} ta ({{ number_format($percent, 1) }}%)</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                    <h2 class="flex items-center gap-2 text-xl font-extrabold text-[#101a36]">
                        Silent guruhlar
                        <x-admin-icon name="info" class="h-5 w-5 text-[#8aa0c2]" />
                    </h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($silentGroups as $group)
                            @php
                                $tone = $groupToneMap[$group['tone']] ?? $groupToneMap['blue'];
                            @endphp
                            <article class="rounded-lg border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-slate-50/70">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                        <x-admin-icon name="users" class="h-8 w-8" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h3 class="truncate text-lg font-extrabold text-[#101a36]">{{ $group['name'] }}</h3>
                                                <p class="text-sm font-semibold text-[#52688d]">{{ $group['meta'] }}</p>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-sm font-semibold text-[#52688d]">Faollik</div>
                                                <div class="text-lg font-extrabold text-red-600">{{ $group['activity'] }}%</div>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex flex-wrap items-center gap-5 text-sm font-semibold text-[#405987]">
                                            <span class="inline-flex items-center gap-2">
                                                <x-admin-icon name="message" class="h-4 w-4" />
                                                {{ $group['posts'] }} post
                                            </span>
                                            <span class="inline-flex items-center gap-2">
                                                <x-admin-icon name="clipboard-check" class="h-4 w-4" />
                                                {{ $group['tasks'] }} topshiriq
                                            </span>
                                            <span class="ml-auto h-2 w-20 rounded-full bg-slate-200">
                                                <span class="block h-2 rounded-full {{ $tone['bar'] }}" style="width: {{ $group['activity'] }}%"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            </div>

            <section class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
                <div class="px-5 pt-5">
                    <h2 class="text-xl font-extrabold text-[#101a36]">Aralashuv talab qiladigan holatlar</h2>
                    <div class="mt-5 flex gap-12 overflow-x-auto border-b border-slate-200 text-sm font-extrabold text-[#405987]">
                        @foreach (['Savollar', 'SLA', 'Silent guruhlar', 'Dars sifati'] as $index => $tab)
                            <button type="button" class="whitespace-nowrap border-b-2 px-2 pb-4 {{ $index === 0 ? 'border-[#1683f7] text-[#1683f7]' : 'border-transparent hover:text-[#1683f7]' }}">
                                {{ $tab }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[1120px] w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-white text-left text-[#405987]">
                            <tr>
                                <th class="px-5 py-3 font-extrabold">Muammo</th>
                                <th class="px-4 py-3 font-extrabold">O'qituvchi</th>
                                <th class="px-4 py-3 font-extrabold">Guruh/Kurs</th>
                                <th class="px-4 py-3 font-extrabold">Daraja</th>
                                <th class="px-4 py-3 font-extrabold">Sabab</th>
                                <th class="px-4 py-3 font-extrabold">Tavsiya</th>
                                <th class="px-4 py-3 text-center font-extrabold">Amallar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($interventionRows as $row)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-5 py-3 font-extrabold text-[#243858]">{{ $row['problem'] }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-xs font-extrabold text-[#0f2b46] ring-2 ring-blue-50">{{ $row['initials'] }}</span>
                                            <span class="font-semibold text-[#243858]">{{ $row['teacher'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-[#243858]">{{ $row['group'] }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $levelClasses[$row['level']['key']] ?? $levelClasses['medium'] }}">{{ $row['level']['label'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-[#405987]">{{ $row['reason'] }}</td>
                                    <td class="px-4 py-3 font-semibold text-[#243858]">{{ $row['recommendation'] }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-4 text-[#405987]">
                                            <button type="button" title="Xabar" class="transition hover:text-blue-600"><x-admin-icon name="message" class="h-5 w-5" /></button>
                                            <button type="button" title="Email" class="transition hover:text-blue-600"><x-admin-icon name="mail" class="h-5 w-5" /></button>
                                            <button type="button" title="Ochish" class="transition hover:text-blue-600"><x-admin-icon name="external-link" class="h-5 w-5" /></button>
                                            <button type="button" title="Ko'proq" class="transition hover:text-blue-600"><x-admin-icon name="more-vertical" class="h-5 w-5" /></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 text-sm font-semibold text-[#52688d] md:flex-row md:items-center md:justify-between">
                    <span>Jami {{ count($interventionRows) }} ta holat</span>
                    <div class="flex items-center gap-3">
                        <button type="button" class="inline-flex h-10 items-center gap-3 rounded-lg border border-slate-200 px-4 font-extrabold text-[#243858] hover:bg-slate-50">
                            10 qator
                            <x-admin-icon name="chevron-down" class="h-4 w-4" />
                        </button>
                        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-[#8aa0c2] hover:bg-slate-50">
                            <x-admin-icon name="chevron-left" class="h-4 w-4" />
                        </button>
                        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1683f7] font-extrabold text-white shadow-sm shadow-blue-200">1</button>
                        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-[#405987] hover:bg-slate-50">
                            <x-admin-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5">
            <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
                <h2 class="flex items-center gap-3 text-lg font-extrabold text-[#101a36]">
                    <x-admin-icon name="lightbulb" class="h-6 w-6 text-blue-600" />
                    Top tavsiyalar
                </h2>
                <div class="mt-4 space-y-3">
                    @foreach ($topRecommendations as $item)
                        @php $tone = $toneMap[$item['tone']] ?? $toneMap['blue']; @endphp
                        <button type="button" class="flex w-full items-center gap-3 rounded-lg border border-slate-200 p-3 text-left transition hover:border-blue-200 hover:bg-slate-50">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                <x-admin-icon :name="$item['icon']" class="h-6 w-6" />
                            </span>
                            <span class="min-w-0 flex-1 text-sm font-extrabold leading-5 text-[#243858]">{{ $item['label'] }}</span>
                            <x-admin-icon name="arrow-right" class="h-5 w-5 text-[#405987]" />
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
                <h2 class="flex items-center gap-3 text-lg font-extrabold text-[#101a36]">
                    <x-admin-icon name="zap" class="h-6 w-6 text-blue-600" />
                    Tezkor amallar
                </h2>
                <div class="mt-4 space-y-3">
                    @foreach ($quickActions as $action)
                        <button type="button" class="inline-flex h-12 w-full items-center justify-center gap-3 rounded-lg px-4 text-base font-extrabold shadow-sm transition {{ $actionToneMap[$action['tone']] ?? $actionToneMap['white'] }}">
                            <x-admin-icon :name="$action['icon']" class="h-5 w-5" />
                            {{ $action['label'] }}
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
                <h2 class="text-lg font-extrabold text-[#101a36]">Lesson clarity alerts</h2>
                <div class="mt-4 divide-y divide-slate-200">
                    @foreach ($topicAlerts as $alert)
                        <div class="flex items-center gap-3 py-3">
                            <x-admin-icon name="warning" class="h-6 w-6 shrink-0 text-orange-500" />
                            <span class="min-w-0 flex-1 truncate text-sm font-extrabold text-[#243858]">{{ $alert['label'] }}</span>
                            <span class="flex h-8 min-w-8 items-center justify-center rounded-lg bg-rose-50 px-2 text-sm font-extrabold text-rose-600 ring-1 ring-rose-100">{{ $alert['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
</x-admin-shell>

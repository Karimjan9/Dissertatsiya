@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100'],
        'teal' => ['icon' => 'text-teal-600', 'bg' => 'from-teal-50 to-emerald-100'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100'],
        'cyan' => ['icon' => 'text-cyan-500', 'bg' => 'from-cyan-50 to-cyan-100'],
    ];

    $growth = collect($chartData['userGrowth']);
    $maxGrowth = max($growth->max('value'), 1);
    $linePoints = $growth->values()->map(function (array $point, int $index) use ($maxGrowth): string {
        $x = 24 + ($index * 88);
        $y = 190 - (($point['value'] / $maxGrowth) * 140);

        return round($x, 1).','.round($y, 1);
    })->implode(' ');
    $areaPoints = '24,210 '.$linePoints.' 464,210';

    $distributionTotal = max(collect($chartData['roleDistribution'])->sum('value'), 1);
    $gradientCursor = 0;
    $donutParts = collect($chartData['roleDistribution'])->map(function (array $item) use (&$gradientCursor, $distributionTotal): string {
        $start = $gradientCursor;
        $end = $gradientCursor + (($item['value'] / $distributionTotal) * 100);
        $gradientCursor = $end;

        return $item['color'].' '.$start.'% '.$end.'%';
    })->implode(', ');
    $maxBar = max(collect($chartData['courseGroupStats'])->max('value'), 1);
@endphp

<x-admin-shell title="Boshqaruv paneli" active="dashboard">
    <h2 class="text-2xl font-extrabold text-[#101a36]">Asosiy ko'rsatkichlar</h2>

    <div class="mt-5 grid gap-5 md:grid-cols-2 2xl:grid-cols-4">
        @foreach ($stats as $stat)
            @php
                $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                $isDown = ($stat['trend_direction'] ?? 'up') === 'down';
            @endphp
            <a href="{{ $stat['url'] }}" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-6">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                        <x-admin-icon :name="$stat['icon']" class="h-11 w-11" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-base font-semibold text-[#17213c]">{{ $stat['label'] }}</div>
                        <div class="mt-3 text-3xl font-extrabold text-[#101a36]">{{ number_format($stat['value']) }}</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm">
                    <span class="inline-flex items-center gap-2 font-bold {{ $isDown ? 'text-rose-600' : 'text-emerald-600' }}">
                        <x-admin-icon :name="$isDown ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-medium text-slate-500">o'tgan oyga nisbatan</span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.45fr_.95fr_1.25fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-extrabold text-[#101a36]">Foydalanuvchilar o'sishi</h3>
                <button type="button" class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                    6 oy <x-admin-icon name="chevron-down" class="h-4 w-4" />
                </button>
            </div>

            <div class="mt-3 flex items-center gap-3 text-sm font-medium text-slate-600">
                <span class="h-1 w-8 rounded-full bg-[#1683f7]"></span>
                Jami foydalanuvchilar
            </div>

            <svg class="mt-2 h-64 w-full" viewBox="0 0 500 240" fill="none" preserveAspectRatio="none" aria-hidden="true">
                @foreach ([40, 80, 120, 160, 200] as $y)
                    <path d="M24 {{ $y }}H470" stroke="#dbe5f1" stroke-dasharray="4 4"/>
                @endforeach
                <path d="M24 210H470" stroke="#ccd7e5"/>
                <path d="M24 28V210" stroke="#edf2f7"/>
                <path d="M{{ $areaPoints }}" fill="url(#growthArea)"/>
                <polyline points="{{ $linePoints }}" fill="none" stroke="#1683f7" stroke-width="3"/>
                @foreach ($growth as $pointIndex => $point)
                    @php
                        $x = 24 + ($pointIndex * 88);
                        $y = 190 - (($point['value'] / $maxGrowth) * 140);
                    @endphp
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="#fff" stroke="#1683f7" stroke-width="3"/>
                    <text x="{{ $x }}" y="{{ $y - 16 }}" text-anchor="middle" font-size="13" font-weight="600" fill="#1f2a44">{{ number_format($point['value']) }}</text>
                @endforeach
                <defs>
                    <linearGradient id="growthArea" x1="0" y1="50" x2="0" y2="220" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#1683f7" stop-opacity=".22"/>
                        <stop offset="1" stop-color="#1683f7" stop-opacity=".04"/>
                    </linearGradient>
                </defs>
            </svg>

            <div class="grid grid-cols-6 text-center text-sm font-medium text-slate-600">
                @foreach ($growth as $point)
                    <span>{{ $point['label'] }}</span>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h3 class="text-xl font-extrabold text-[#101a36]">Foydalanuvchilar taqsimoti</h3>
            <div class="mt-5 flex justify-center">
                <div class="relative flex h-44 w-44 items-center justify-center rounded-full" style="background: conic-gradient({{ $donutParts }});">
                    <div class="flex h-24 w-24 flex-col items-center justify-center rounded-full bg-white shadow-inner">
                        <span class="text-sm font-semibold text-slate-600">Jami</span>
                        <span class="text-xl font-extrabold text-[#101a36]">{{ number_format($distributionTotal) }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-5 space-y-2">
                @foreach ($chartData['roleDistribution'] as $item)
                    @php $percent = $distributionTotal > 0 ? ($item['value'] / $distributionTotal) * 100 : 0; @endphp
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold text-slate-700">
                            <span class="h-3 w-3 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                            {{ $item['label'] }}
                        </span>
                        <span class="text-slate-600">{{ number_format($item['value']) }} ({{ number_format($percent, 1) }}%)</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h3 class="text-xl font-extrabold text-[#101a36]">Kurslar va guruhlar statistikasi</h3>
            <div class="mt-4 flex items-center gap-2 text-sm font-semibold text-slate-600">
                <span class="h-3 w-4 rounded-sm bg-[#1683f7]"></span>
                Soni
            </div>
            <div class="mt-5 grid h-60 grid-cols-4 items-end gap-8 border-b border-slate-200 px-6">
                @foreach ($chartData['courseGroupStats'] as $bar)
                    @php $barHeight = 24 + (($bar['value'] / $maxBar) * 150); @endphp
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <div class="text-sm font-extrabold text-[#101a36]">{{ number_format($bar['value']) }}</div>
                        <div class="w-12 rounded-t-md" style="height: {{ $barHeight }}px; background-color: {{ $bar['color'] }}"></div>
                        <div class="h-9 text-center text-sm font-medium text-slate-600">{{ $bar['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="mt-5 rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-sm shadow-slate-200/70">
        <h3 class="text-lg font-extrabold text-[#101a36]">Tezkor ma'lumotlar</h3>
        <div class="mt-3 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            @foreach ($quickStats as $quick)
                @php $tone = $toneMap[$quick['tone']] ?? $toneMap['blue']; @endphp
                <div class="flex items-center gap-4 border-slate-200 xl:border-r xl:last:border-r-0">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                        <x-admin-icon :name="$quick['icon']" class="h-8 w-8" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-600">{{ $quick['label'] }}</div>
                        <div class="mt-1 flex flex-wrap items-center gap-3">
                            <span class="text-2xl font-extrabold text-[#101a36]">{{ is_numeric($quick['value']) ? number_format($quick['value']) : $quick['value'] }}</span>
                            @isset($quick['trend'])
                                <span class="inline-flex items-center gap-1 text-sm font-bold text-emerald-600">
                                    <x-admin-icon name="trend-up" class="h-4 w-4" />
                                    {{ $quick['trend'] }}
                                </span>
                            @endisset
                            @isset($quick['meta'])
                                <span class="text-sm font-semibold text-slate-500">{{ $quick['meta'] }}</span>
                            @endisset
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-admin-shell>

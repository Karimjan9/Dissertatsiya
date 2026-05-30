@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'text' => 'text-blue-600'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'text' => 'text-orange-600'],
        'amber' => ['icon' => 'text-amber-500', 'bg' => 'from-amber-50 to-orange-100', 'soft' => 'bg-amber-50', 'text' => 'text-orange-600'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'text' => 'text-rose-600'],
    ];

    $series = collect($passivitySeries);
    $maxSeries = max($series->max('value'), 1);
    $linePoints = $series->values()->map(function (array $point, int $index) use ($maxSeries): string {
        $x = 35 + ($index * 98);
        $y = 170 - (($point['value'] / $maxSeries) * 118);

        return round($x, 1).','.round($y, 1);
    })->implode(' ');
    $areaPoints = '35,195 '.$linePoints.' 525,195';

    $riskTotal = max(collect($riskDistribution)->sum('value'), 1);
    $riskCursor = 0;
    $donutParts = collect($riskDistribution)->map(function (array $item) use (&$riskCursor, $riskTotal): string {
        $start = $riskCursor;
        $end = $riskCursor + (($item['value'] / $riskTotal) * 100);
        $riskCursor = $end;

        return $item['color'].' '.$start.'% '.$end.'%';
    })->implode(', ');
    $maxReason = max(collect($reasonAnalysis)->max('value'), 1);
@endphp

<x-admin-shell title="Xavf ostidagi foydalanuvchilar" subtitle="Passiv talabalar, smart ogohlantirishlar va tavsiyalar" active="users-risk">
    <div class="grid gap-5 xl:grid-cols-4">
        @foreach ($riskStats as $stat)
            @php $tone = $toneMap[$stat['tone']] ?? $toneMap['orange']; @endphp
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <div class="flex items-center gap-6">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                        <x-admin-icon :name="$stat['icon']" class="h-11 w-11" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-base font-extrabold text-[#17213c]">{{ $stat['label'] }}</div>
                        <div class="mt-3 text-3xl font-extrabold text-[#101a36]">{{ number_format($stat['value']) }}</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm">
                    <span class="inline-flex items-center gap-2 font-bold {{ $stat['tone'] === 'rose' ? 'text-rose-600' : 'text-orange-600' }}">
                        <x-admin-icon name="trend-up" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-medium text-slate-500">{{ $stat['meta'] }}</span>
                </div>
            </section>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.45fr_.9fr_1.05fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-[#101a36]">Passivlik dinamikasi</h2>
                <button type="button" class="flex h-10 items-center gap-2 rounded-lg border border-slate-200 px-4 text-sm font-bold text-[#405987]">
                    6 oy <x-admin-icon name="chevron-down" class="h-4 w-4" />
                </button>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm font-semibold text-[#52688d]">
                <span class="h-3 w-3 rounded-sm bg-[#1683f7]"></span>
                Passiv foydalanuvchilar soni
            </div>
            <svg class="mt-2 h-60 w-full" viewBox="0 0 575 230" fill="none" preserveAspectRatio="none" aria-hidden="true">
                @foreach ([45, 80, 115, 150, 185] as $lineY)
                    <path d="M35 {{ $lineY }}H540" stroke="#dbe5f1" stroke-dasharray="4 4"/>
                @endforeach
                <path d="M35 195H540" stroke="#ccd7e5"/>
                <path d="M{{ $areaPoints }}" fill="url(#riskLineArea)"/>
                <polyline points="{{ $linePoints }}" fill="none" stroke="#1683f7" stroke-width="3"/>
                @foreach ($series as $index => $point)
                    @php
                        $x = 35 + ($index * 98);
                        $y = 170 - (($point['value'] / $maxSeries) * 118);
                    @endphp
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="#1683f7"/>
                    <text x="{{ $x }}" y="{{ $y - 13 }}" text-anchor="middle" font-size="14" font-weight="700" fill="#1683f7">{{ number_format($point['value']) }}</text>
                @endforeach
                <defs>
                    <linearGradient id="riskLineArea" x1="0" y1="55" x2="0" y2="200" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#1683f7" stop-opacity=".2"/>
                        <stop offset="1" stop-color="#1683f7" stop-opacity=".04"/>
                    </linearGradient>
                </defs>
            </svg>
            <div class="grid grid-cols-6 text-center text-sm font-medium text-[#52688d]">
                @foreach ($series as $point)
                    <span>{{ $point['label'] }}</span>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Risk darajasi taqsimoti</h2>
            <div class="mt-5 grid items-center gap-5 md:grid-cols-[180px_minmax(0,1fr)]">
                <div class="relative flex h-44 w-44 items-center justify-center rounded-full" style="background: conic-gradient({{ $donutParts }});">
                    <div class="flex h-24 w-24 flex-col items-center justify-center rounded-full bg-white shadow-inner">
                        <span class="text-sm font-semibold text-[#52688d]">Jami</span>
                        <span class="text-2xl font-extrabold text-[#101a36]">{{ number_format($riskTotal) }}</span>
                        <span class="text-xs font-medium text-[#52688d]">foydalanuvchi</span>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach ($riskDistribution as $item)
                        @php $percent = $riskTotal ? ($item['value'] / $riskTotal) * 100 : 0; @endphp
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex items-center gap-3 font-bold text-[#405987]">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                                {{ $item['label'] }}
                            </span>
                            <span class="font-semibold text-[#405987]">{{ number_format($item['value']) }} ({{ number_format($percent, 1) }}%)</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Sabablar bo'yicha tahlil</h2>
            <div class="mt-5 space-y-5">
                @foreach ($reasonAnalysis as $reason)
                    @php $width = ($reason['value'] / $maxReason) * 100; @endphp
                    <div class="grid grid-cols-[145px_minmax(0,1fr)_42px] items-center gap-4">
                        <div class="text-sm font-semibold text-[#405987]">{{ $reason['label'] }}</div>
                        <div class="h-4 rounded-sm bg-slate-100">
                            <div class="h-4 rounded-sm bg-[#1683f7]" style="width: {{ $width }}%"></div>
                        </div>
                        <div class="text-right text-sm font-extrabold text-[#101a36]">{{ number_format($reason['value']) }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="mt-5 grid gap-5 2xl:grid-cols-[minmax(0,1fr)_560px]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="flex flex-col gap-4 border-b border-slate-200 px-5 py-4 xl:flex-row xl:items-center xl:justify-between">
                <h2 class="text-xl font-extrabold text-[#101a36]">Xavf ro'yxati</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach (['Risk darajasi', 'Guruh', 'Oxirgi faollik', 'Status'] as $filter)
                        <button type="button" class="flex h-10 min-w-40 items-center justify-between gap-5 rounded-lg border border-slate-200 px-3 text-sm font-medium text-[#405987] hover:bg-slate-50">
                            <span>{{ $filter }}</span>
                            <span class="inline-flex items-center gap-2">
                                Barchasi
                                <x-admin-icon name="chevron-down" class="h-4 w-4" />
                            </span>
                        </button>
                    @endforeach
                    <button type="button" class="inline-flex h-10 items-center gap-2 rounded-lg border border-blue-300 px-4 text-sm font-bold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="refresh" class="h-4 w-4" />
                        Filtrlarni tozalash
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[980px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-white text-left text-[#17213c]">
                        <tr>
                            <th class="px-5 py-3 font-extrabold">Foydalanuvchi</th>
                            <th class="px-4 py-3 font-extrabold">Guruh</th>
                            <th class="px-4 py-3 font-extrabold">Oxirgi faollik</th>
                            <th class="px-4 py-3 font-extrabold">Muammo</th>
                            <th class="px-4 py-3 font-extrabold">Risk</th>
                            <th class="px-4 py-3 font-extrabold">Tavsiya</th>
                            <th class="px-4 py-3 font-extrabold">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($riskUsers as $user)
                            @php
                                $groupName = $user->groups->first()?->name ?? ['Frontend-21', 'Marketing-11', 'AI Lab', 'Python-102', 'Data-45'][$loop->index % 5];
                                $daysInactive = max(1, now()->diffInDays($user->updated_at ?? now()));
                                $risk = $user->latestRiskScore;
                                $problem = collect($risk?->reasons ?? [])->first() ?? match (true) {
                                    $user->status === 'blocked' => 'Shubhali akkaunt',
                                    $daysInactive >= 14 => "Kirish yo'q",
                                    $daysInactive >= 7 => 'Topshiriq kechikkan',
                                    default => 'Past natija',
                                };
                                $riskLevel = match ($risk?->level) {
                                    'high' => 'Yuqori',
                                    'medium' => "O'rta",
                                    default => 'Past',
                                };
                                $riskClass = match ($risk?->level) {
                                    'high' => 'bg-rose-100 text-rose-700',
                                    'medium' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-blue-100 text-blue-700',
                                };
                                $recommendation = $risk?->recommendation ?? match ($problem) {
                                    "Kirish yo'q" => 'Ota-onaga/boshqaruvchiga xabar',
                                    'Shubhali akkaunt' => 'Akkauntni tekshirish',
                                    'Past natija' => 'Mentorga biriktirish',
                                    default => 'Eslatma yuborish',
                                };
                                $avatarClass = ['bg-violet-100 text-violet-700', 'bg-rose-100 text-rose-700', 'bg-blue-100 text-blue-700', 'bg-emerald-100 text-emerald-700', 'bg-orange-100 text-orange-700'][$loop->index % 5];
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-extrabold {{ $avatarClass }}">
                                            {{ str($user->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $user) }}" class="font-extrabold text-[#101a36] hover:text-[#1683f7]">{{ $user->name }}</a>
                                            <div class="text-xs font-medium text-[#52688d]">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-[#405987]">{{ $groupName }}</td>
                                <td class="px-4 py-3 font-semibold text-[#405987]">{{ $daysInactive }} kun oldin</td>
                                <td class="px-4 py-3 font-semibold text-[#405987]">{{ $problem }}</td>
                                <td class="px-4 py-3"><span class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $riskClass }}">{{ $riskLevel }}</span></td>
                                <td class="px-4 py-3">
                                    <button type="button" class="rounded-lg border border-blue-300 px-3 py-2 text-xs font-extrabold text-[#1683f7] hover:bg-blue-50">{{ $recommendation }}</button>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-4 text-[#405987]">
                                        <a href="{{ route('admin.users.show', $user) }}" title="Ko'rish" class="hover:text-blue-600"><x-admin-icon name="eye" class="h-5 w-5" /></a>
                                        <a href="#" title="Xabar" class="hover:text-blue-600"><x-admin-icon name="mail" class="h-5 w-5" /></a>
                                        <button type="button" title="Ko'proq" class="hover:text-blue-600"><x-admin-icon name="more-vertical" class="h-5 w-5" /></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-sm font-semibold text-slate-500">Xavf ostidagi foydalanuvchilar topilmadi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 text-sm font-medium text-[#52688d] md:flex-row md:items-center md:justify-between">
                <span>Jami {{ number_format($riskUsers->total()) }} xavf ostidagi foydalanuvchi</span>
                <div class="flex items-center gap-2">
                    <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 font-bold text-[#243858]">10 qator</button>
                    {{ $riskUsers->onEachSide(1)->links() }}
                </div>
            </div>
        </section>

        <aside class="space-y-5">
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-xl font-extrabold text-[#101a36]">Smart ogohlantirishlar</h2>
                <div class="mt-4 divide-y divide-slate-200">
                    @foreach ($smartAlerts as $alert)
                        @php $tone = $toneMap[$alert['tone']] ?? $toneMap['orange']; @endphp
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-admin-icon :name="$alert['icon']" class="h-5 w-5 {{ $tone['icon'] }}" />
                                <span class="font-semibold text-[#405987]">{{ $alert['text'] }}</span>
                            </div>
                            <span class="text-xs font-medium text-[#52688d]">{{ $alert['time'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-xl font-extrabold text-[#101a36]">Tizim tavsiyalari</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-3 2xl:grid-cols-3">
                    @foreach ($systemRecommendations as $item)
                        @php $tone = $toneMap[$item['tone']] ?? $toneMap['blue']; @endphp
                        <a href="#" class="rounded-lg {{ $tone['soft'] }} p-4 ring-1 ring-slate-200/70 hover:ring-blue-200">
                            <div class="flex items-center gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                    <x-admin-icon :name="$item['icon']" class="h-7 w-7" />
                                </span>
                                <div class="min-w-0">
                                    <div class="text-2xl font-extrabold text-[#101a36]">{{ $item['value'] }}</div>
                                    <div class="text-xs font-semibold text-[#405987]">{{ $item['label'] }}</div>
                                </div>
                            </div>
                            <div class="mt-3 flex justify-end {{ $tone['text'] }}">
                                <x-admin-icon name="arrow-right" class="h-5 w-5" />
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-xl font-extrabold text-[#101a36]">Tezkor amallar</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-3">
                    <button type="button" class="flex h-16 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="send" class="h-7 w-7" />
                        Bulk message
                    </button>
                    <button type="button" class="flex h-16 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="user-plus" class="h-7 w-7" />
                        Mentorga biriktirish
                    </button>
                    <button type="button" class="flex h-16 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="download" class="h-7 w-7" />
                        Hisobot yuklash
                    </button>
                </div>
            </section>
        </aside>
    </div>
</x-admin-shell>

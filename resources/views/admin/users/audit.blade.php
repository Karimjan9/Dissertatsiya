@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'text' => 'text-blue-600', 'bar' => 'bg-blue-500'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'bar' => 'bg-emerald-500'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'text' => 'text-orange-600', 'bar' => 'bg-orange-500'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'soft' => 'bg-violet-50', 'text' => 'text-violet-600', 'bar' => 'bg-violet-500'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'text' => 'text-rose-600', 'bar' => 'bg-rose-500'],
    ];

    $loginTotal = max(collect($loginSecurity)->sum('value'), 1);
    $loginCursor = 0;
    $loginDonut = collect($loginSecurity)->map(function (array $item) use (&$loginCursor, $loginTotal): string {
        $start = $loginCursor;
        $end = $loginCursor + (($item['value'] / $loginTotal) * 100);
        $loginCursor = $end;

        return $item['color'].' '.$start.'% '.$end.'%';
    })->implode(', ');

    $resultClasses = [
        'Success' => 'bg-emerald-100 text-emerald-700',
        'Failed' => 'bg-rose-100 text-rose-700',
        'Warning' => 'bg-amber-100 text-amber-700',
    ];
    $statusClasses = [
        'Active' => 'bg-emerald-100 text-emerald-700',
        'Blocked' => 'bg-rose-100 text-rose-700',
        'Pending' => 'bg-amber-100 text-amber-700',
    ];
@endphp

<x-admin-shell title="Audit va shubhali akkauntlar" subtitle="Duplicate account detection, login monitoring va status tarixi" active="users-audit">
    <div class="grid gap-5 xl:grid-cols-4">
        @foreach ($auditStats as $stat)
            @php
                $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                $isGreen = $stat['direction'] === 'up-green';
            @endphp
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
                    <span class="inline-flex items-center gap-2 font-bold {{ $isGreen ? 'text-emerald-600' : ($stat['tone'] === 'rose' ? 'text-rose-600' : 'text-orange-600') }}">
                        <x-admin-icon name="trend-up" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-medium text-slate-500">{{ $stat['meta'] }}</span>
                </div>
            </section>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 2xl:grid-cols-[minmax(0,1.45fr)_minmax(470px,.95fr)]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="px-5 pt-5">
                <h2 class="text-xl font-extrabold text-[#101a36]">Ehtimoliy takroriy akkauntlar</h2>
            </div>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-[920px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="text-left text-[#52688d]">
                        <tr>
                            <th class="px-5 py-3 font-extrabold">Asosiy foydalanuvchi</th>
                            <th class="px-4 py-3 font-extrabold">Mos keluvchi akkaunt</th>
                            <th class="px-4 py-3 font-extrabold">O'xshashlik sababi</th>
                            <th class="px-4 py-3 font-extrabold">Ishonch darajasi</th>
                            <th class="px-4 py-3 font-extrabold">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($duplicateAccounts as $duplicate)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-sm font-extrabold text-[#0f2b46]">
                                            {{ str($duplicate['primary']->name)->substr(0, 1)->upper() }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $duplicate['primary']) }}" class="font-extrabold text-[#101a36] hover:text-[#1683f7]">{{ $duplicate['primary']->name }}</a>
                                            <div class="text-xs font-medium text-[#52688d]">{{ $duplicate['primary']->email }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">ID: {{ str_pad((string) $duplicate['primary']->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-orange-100 to-blue-100 text-sm font-extrabold text-[#0f2b46]">
                                            {{ str($duplicate['matched']->name)->substr(0, 1)->upper() }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-[#101a36]">{{ $duplicate['matched']->name }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">{{ $duplicate['matched']->email }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">ID: {{ str_pad((string) $duplicate['matched']->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-lg bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">{{ $duplicate['reason'] }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 font-extrabold text-[#17213c]">{{ $duplicate['confidence'] }}%</span>
                                        <div class="h-1.5 w-24 rounded-full bg-slate-200">
                                            <div class="h-1.5 rounded-full bg-emerald-500" style="width: {{ $duplicate['confidence'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="rounded-lg border border-blue-300 px-3 py-2 text-xs font-extrabold text-[#1683f7] hover:bg-blue-50">Tekshirish</button>
                                        <button type="button" class="rounded-lg border border-blue-300 px-3 py-2 text-xs font-extrabold text-[#1683f7] hover:bg-blue-50">Birlashtirish</button>
                                        <button type="button" class="rounded-lg border border-rose-300 px-3 py-2 text-xs font-extrabold text-rose-600 hover:bg-rose-50">Bloklash</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-sm font-semibold text-slate-500">Takroriy akkauntlar topilmadi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center border-t border-slate-200 px-5 py-3">
                <a href="#" class="inline-flex items-center gap-2 text-sm font-extrabold text-[#1683f7]">
                    Barcha takroriy akkauntlarni ko'rish
                    <x-admin-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Login xavfsizligi</h2>
            <div class="mt-5 grid gap-5 xl:grid-cols-[220px_minmax(0,1fr)]">
                <div>
                    <div class="relative mx-auto flex h-48 w-48 items-center justify-center rounded-full" style="background: conic-gradient({{ $loginDonut }});">
                        <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white shadow-inner">
                            <span class="text-3xl font-extrabold text-[#101a36]">{{ number_format($loginTotal) }}</span>
                            <span class="text-sm font-semibold text-[#52688d]">Jami loginlar</span>
                        </div>
                    </div>
                    <div class="mt-4 space-y-3">
                        @foreach ($loginSecurity as $item)
                            @php $percent = ($item['value'] / $loginTotal) * 100; @endphp
                            <div class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-3 font-semibold text-[#405987]">
                                    <span class="h-3 w-3 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="font-semibold text-[#405987]">{{ number_format($item['value']) }} ({{ number_format($percent, 1) }}%)</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-extrabold text-[#405987]">Xavfsizlik ogohlantirishlari</h3>
                    <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                        @foreach ($securityWarnings as $warning)
                            @php $tone = $toneMap[$warning['tone']] ?? $toneMap['rose']; @endphp
                            <a href="#" class="flex items-center justify-between border-b border-slate-200 px-4 py-4 last:border-b-0 hover:bg-slate-50">
                                <span class="flex items-center gap-4 text-sm font-semibold text-[#405987]">
                                    <x-admin-icon :name="$warning['icon']" class="h-6 w-6 {{ $tone['icon'] }}" />
                                    {{ $warning['label'] }}
                                </span>
                                <span class="flex items-center gap-4">
                                    <span class="rounded-lg bg-slate-100 px-3 py-1 text-sm font-extrabold text-[#405987]">{{ $warning['value'] }}</span>
                                    <x-admin-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-[#52688d]" />
                                </span>
                            </a>
                        @endforeach
                    </div>
                    <button type="button" class="mt-4 flex h-12 w-full items-center justify-center gap-3 rounded-lg bg-[#1683f7] text-sm font-extrabold text-white shadow-sm hover:bg-blue-700">
                        <x-admin-icon name="shield" class="h-5 w-5" />
                        2FA tavsiya yuborish
                    </button>
                </div>
            </div>
        </section>
    </div>

    <div class="mt-5 grid gap-5 2xl:grid-cols-[minmax(0,1.45fr)_minmax(470px,.95fr)]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="px-5 pt-5">
                <h2 class="text-xl font-extrabold text-[#101a36]">Faollik jurnali</h2>
            </div>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-[980px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="text-left text-[#52688d]">
                        <tr>
                            <th class="px-5 py-3 font-extrabold">Sana va vaqt</th>
                            <th class="px-4 py-3 font-extrabold">Foydalanuvchi</th>
                            <th class="px-4 py-3 font-extrabold">Harakat</th>
                            <th class="px-4 py-3 font-extrabold">IP / Qurilma</th>
                            <th class="px-4 py-3 font-extrabold">Natija</th>
                            <th class="px-4 py-3 font-extrabold">Izoh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($activityLogs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-3 font-medium text-[#405987]">
                                        <x-admin-icon name="clock" class="h-5 w-5" />
                                        {{ $log['date'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-xs font-extrabold text-[#0f2b46]">
                                            {{ str($log['user']->name)->substr(0, 1)->upper() }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-[#101a36]">{{ $log['user']->name }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">ID: {{ str_pad((string) $log['user']->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-[#405987]">{{ $log['action'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-extrabold text-[#405987]">{{ $log['ip'] }}</div>
                                    <div class="text-xs font-medium text-[#52688d]">{{ $log['device'] }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $resultClasses[$log['result']] ?? 'bg-slate-100 text-slate-700' }}">{{ $log['result'] }}</span>
                                </td>
                                <td class="px-4 py-3 font-medium text-[#52688d]">{{ $log['note'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-slate-200 px-5 py-4 text-sm font-medium text-[#52688d]">
                <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 font-bold text-[#243858]">10 qator</button>
                <div class="flex items-center gap-2">
                    <button type="button" class="rounded-lg border border-slate-200 px-3 py-2"><x-admin-icon name="chevron-left" class="h-4 w-4" /></button>
                    <button type="button" class="rounded-lg bg-[#1683f7] px-4 py-2 font-extrabold text-white">1</button>
                    <button type="button" class="rounded-lg px-4 py-2 font-bold text-[#405987]">2</button>
                    <button type="button" class="rounded-lg px-4 py-2 font-bold text-[#405987]">3</button>
                    <button type="button" class="rounded-lg px-4 py-2 font-bold text-[#405987]">4</button>
                    <span class="px-2">...</span>
                    <button type="button" class="rounded-lg px-4 py-2 font-bold text-[#405987]">25</button>
                    <button type="button" class="rounded-lg border border-slate-200 px-3 py-2"><x-admin-icon name="chevron-down" class="h-4 w-4 -rotate-90" /></button>
                </div>
            </div>
        </section>

        <div class="space-y-5">
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-xl font-extrabold text-[#101a36]">Status tarixi</h2>
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    @foreach ($statusHistory as $status)
                        <div class="grid grid-cols-[150px_1fr_76px_28px_76px_1.5fr_48px] items-center gap-3 border-b border-slate-200 px-4 py-3 text-sm last:border-b-0">
                            <div class="flex items-center gap-3 font-extrabold text-[#405987]">
                                <span class="h-2.5 w-2.5 rounded-full {{ $status['new'] === 'Blocked' ? 'bg-rose-500' : ($status['old'] === 'Pending' ? 'bg-orange-500' : 'bg-emerald-500') }}"></span>
                                {{ $status['date'] }}
                            </div>
                            <div>
                                <div class="font-semibold text-[#405987]">{{ $status['user']->name }}</div>
                                <div class="text-xs font-medium text-[#52688d]">(ID: {{ str_pad((string) $status['user']->id, 5, '0', STR_PAD_LEFT) }})</div>
                            </div>
                            <span class="rounded-lg px-3 py-1 text-center text-xs font-extrabold {{ $statusClasses[$status['old']] ?? 'bg-slate-100 text-slate-700' }}">{{ $status['old'] }}</span>
                            <x-admin-icon name="arrow-right" class="h-5 w-5 text-[#52688d]" />
                            <span class="rounded-lg px-3 py-1 text-center text-xs font-extrabold {{ $statusClasses[$status['new']] ?? 'bg-slate-100 text-slate-700' }}">{{ $status['new'] }}</span>
                            <div class="text-xs font-medium text-[#52688d]">{{ $status['note'] }}</div>
                            <div class="text-xs font-medium text-[#52688d]">Admin</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-xl font-extrabold text-[#101a36]">Tezkor tekshiruv</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    <button type="button" class="flex h-14 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="id-card" class="h-6 w-6" />
                        Shubhali akkauntlarni ko'rish
                    </button>
                    <button type="button" class="flex h-14 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="download" class="h-6 w-6" />
                        Fail loglarini eksport qilish
                    </button>
                    <button type="button" class="flex h-14 items-center justify-center gap-3 rounded-lg border border-blue-300 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                        <x-admin-icon name="lock" class="h-6 w-6" />
                        Bloklanganlarni tekshirish
                    </button>
                </div>
            </section>
        </div>
    </div>
</x-admin-shell>

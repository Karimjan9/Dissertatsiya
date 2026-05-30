@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'text' => 'text-blue-600'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'text' => 'text-orange-600'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'text' => 'text-rose-600'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'soft' => 'bg-violet-50', 'text' => 'text-violet-600'],
    ];

    $loadClasses = [
        'critical' => 'bg-rose-100 text-rose-700',
        'high' => 'bg-orange-100 text-orange-700',
        'medium' => 'bg-amber-100 text-amber-700',
        'normal' => 'bg-emerald-100 text-emerald-700',
        'low' => 'bg-blue-100 text-blue-700',
        'leave' => 'bg-violet-100 text-violet-700',
    ];
    $statusClasses = [
        'active' => 'bg-emerald-100 text-emerald-700',
        'warning' => 'bg-amber-100 text-amber-700',
        'blocked' => 'bg-rose-100 text-rose-700',
        'leave' => 'bg-blue-100 text-blue-700',
    ];
    $loadMeterClasses = [
        'critical' => 'bg-rose-500',
        'high' => 'bg-orange-500',
        'medium' => 'bg-amber-500',
        'normal' => 'bg-emerald-500',
        'low' => 'bg-blue-500',
        'leave' => 'bg-violet-500',
    ];
@endphp

<x-admin-shell title="O'qituvchilar" subtitle="O'qituvchilarni aqlli monitoring qilish va boshqarish" active="teachers">
    <div class="grid gap-5 2xl:grid-cols-5 xl:grid-cols-3">
        @foreach ($teacherStats as $stat)
            @php
                $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                $isDown = $stat['direction'] === 'down';
                $isOrange = $stat['direction'] === 'up-orange';
            @endphp
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <div class="flex items-center gap-6">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                        <x-admin-icon :name="$stat['icon']" class="h-11 w-11" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-base font-extrabold text-[#17213c]">{{ $stat['label'] }}</div>
                        <div class="mt-3 text-3xl font-extrabold text-[#101a36]">
                            {{ is_numeric($stat['value']) ? number_format($stat['value'], is_float($stat['value']) ? 1 : 0) : $stat['value'] }}
                            @if ($stat['suffix'])
                                <span class="text-xl">{{ $stat['suffix'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm">
                    <span class="inline-flex items-center gap-2 font-bold {{ $isDown ? 'text-emerald-600' : ($isOrange ? 'text-orange-600' : 'text-emerald-600') }}">
                        <x-admin-icon :name="$isDown ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-medium text-slate-500">o'tgan oyga nisbatan</span>
                </div>
            </section>
        @endforeach
    </div>

    <section class="mt-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="relative w-full xl:max-w-[520px]">
                <x-admin-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" />
                <input type="search" placeholder="Ism, email yoki fan bo'yicha qidirish" class="h-12 w-full rounded-lg border-slate-200 pl-12 text-base font-medium text-[#405987] shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="button" class="inline-flex h-12 items-center gap-3 rounded-lg border border-slate-200 px-5 text-base font-extrabold text-[#405987] hover:bg-slate-50">
                    <x-admin-icon name="download" class="h-5 w-5" />
                    Eksport
                </button>
                <button type="button" class="inline-flex h-12 items-center gap-4 rounded-lg border border-slate-200 px-5 text-base font-extrabold text-[#405987] hover:bg-slate-50">
                    Bulk actions
                    <x-admin-icon name="chevron-down" class="h-5 w-5" />
                </button>
                <a href="{{ route('admin.teachers.intelligence') }}" class="inline-flex h-12 items-center gap-3 rounded-lg border border-blue-200 bg-blue-50 px-5 text-base font-extrabold text-blue-700 shadow-sm hover:bg-blue-100">
                    <x-admin-icon name="gauge" class="h-5 w-5" />
                    Intelligence
                </a>
                <a href="{{ route('admin.users.create') }}" class="inline-flex h-12 items-center gap-3 rounded-lg bg-[#1683f7] px-6 text-base font-extrabold text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                    <x-admin-icon name="plus" class="h-5 w-5" />
                    Yangi o'qituvchi
                </a>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-3">
            @foreach (["Yo'nalish", 'Holat', 'Yuklama', 'Guruhlar', 'Javob vaqti'] as $filter)
                <button type="button" class="flex h-11 min-w-36 items-center justify-between gap-5 rounded-lg border border-slate-200 px-4 text-sm font-extrabold text-[#17213c] hover:bg-slate-50">
                    <span>{{ $filter }}</span>
                    <x-admin-icon name="chevron-down" class="h-4 w-4 text-[#52688d]" />
                </button>
            @endforeach
        </div>
    </section>

    <div class="mt-5 grid gap-5 2xl:grid-cols-[minmax(0,1fr)_310px]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="px-5 pt-5">
                <h2 class="text-xl font-extrabold text-[#101a36]">O'qituvchilar ro'yxati</h2>
                <div class="mt-5 flex gap-8 overflow-x-auto border-b border-slate-200 text-sm font-extrabold text-[#405987]">
                    @foreach (['Barchasi', 'Faollar', 'Yuklamasi yuqori', 'Samaradorligi yuqori', 'Burnout xavfi', "Ta'tilda"] as $index => $tab)
                        <button type="button" class="whitespace-nowrap border-b-2 px-1 pb-4 {{ $index === 0 ? 'border-[#1683f7] text-[#1683f7]' : 'border-transparent hover:text-[#1683f7]' }}">
                            {{ $tab }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[1180px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-white text-left text-[#17213c]">
                        <tr>
                            <th class="px-5 py-3"><input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"></th>
                            <th class="px-4 py-3 font-extrabold">O'qituvchi</th>
                            <th class="px-4 py-3 font-extrabold">Yo'nalish</th>
                            <th class="px-4 py-3 font-extrabold">Guruhlar</th>
                            <th class="px-4 py-3 font-extrabold">Talabalar</th>
                            <th class="px-4 py-3 font-extrabold">Tekshirilmagan ishlar</th>
                            <th class="px-4 py-3 font-extrabold">Javob vaqti</th>
                            <th class="px-4 py-3 font-extrabold">Yuklama</th>
                            <th class="px-4 py-3 font-extrabold">Samaradorlik</th>
                            <th class="px-4 py-3 font-extrabold">Holat</th>
                            <th class="px-4 py-3 font-extrabold">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($teacherRows as $row)
                            @php
                                $teacher = $row['teacher'];
                                $isDemo = ! ($teacher instanceof \App\Models\User);
                                $uncheckedClass = $row['unchecked_count'] >= 50 ? 'text-rose-600' : ($row['unchecked_count'] >= 20 ? 'text-orange-600' : 'text-emerald-600');
                                $loadClass = $loadClasses[$row['load']['key']] ?? $loadClasses['normal'];
                                $loadMeterClass = $loadMeterClasses[$row['load']['key']] ?? $loadMeterClasses['normal'];
                                $loadScore = $row['load_score'] ?? match ($row['load']['key']) {
                                    'critical' => 92,
                                    'high' => 76,
                                    'medium' => 58,
                                    'low' => 31,
                                    'leave' => 12,
                                    default => 48,
                                };
                                $statusClass = $statusClasses[$row['status']['key']] ?? $statusClasses['active'];
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3"><input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-sm font-extrabold text-[#0f2b46] ring-2 ring-blue-50">
                                            {{ str($teacher->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-[#101a36]">{{ $teacher->name }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">{{ $teacher->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-[#405987]">{{ $row['direction'] }}</td>
                                <td class="px-4 py-3 text-center font-extrabold text-[#17213c]">{{ number_format($row['groups_count']) }}</td>
                                <td class="px-4 py-3 text-center font-extrabold text-[#17213c]">{{ number_format($row['students_count']) }}</td>
                                <td class="px-4 py-3 text-center font-extrabold {{ $uncheckedClass }}">{{ number_format($row['unchecked_count']) }}</td>
                                <td class="px-4 py-3 font-extrabold text-[#17213c]">{{ $row['response_time'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="w-36">
                                        <div class="mb-2 flex items-center justify-between gap-3">
                                            <span class="rounded-lg px-2.5 py-1 text-xs font-extrabold {{ $loadClass }}">{{ $row['load']['label'] }}</span>
                                            <span class="text-xs font-extrabold text-[#17213c]">{{ $loadScore }}%</span>
                                        </div>
                                        <div class="h-2 rounded-full bg-slate-200">
                                            <div class="h-2 rounded-full {{ $loadMeterClass }}" style="width: {{ $loadScore }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 font-extrabold text-[#17213c]">{{ $row['efficiency'] }}</span>
                                        <div class="h-1.5 w-20 rounded-full bg-slate-200">
                                            <div class="h-1.5 rounded-full bg-emerald-500" style="width: {{ $row['efficiency'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $statusClass }}">
                                        <span class="h-2 w-2 rounded-full bg-current"></span>
                                        {{ $row['status']['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3 text-[#405987]">
                                        <a href="{{ $isDemo ? '#' : route('admin.users.show', $teacher) }}" title="Ko'rish" class="hover:text-blue-600"><x-admin-icon name="eye" class="h-5 w-5" /></a>
                                        <a href="{{ $isDemo ? '#' : route('admin.users.edit', $teacher) }}" title="Tahrirlash" class="hover:text-blue-600"><x-admin-icon name="pencil" class="h-5 w-5" /></a>
                                        <button type="button" title="Xabar" class="hover:text-blue-600"><x-admin-icon name="message" class="h-5 w-5" /></button>
                                        <button type="button" title="Guruhga biriktirish" class="hover:text-blue-600"><x-admin-icon name="user-plus" class="h-5 w-5" /></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-5 py-12 text-center text-sm font-semibold text-slate-500">O'qituvchilar topilmadi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 text-sm font-medium text-[#52688d] md:flex-row md:items-center md:justify-between">
                <span>Jami {{ number_format($teacherRows->total()) }} o'qituvchi</span>
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 font-bold text-[#243858]">10 qator</button>
                    {{ $teacherRows->onEachSide(1)->links() }}
                </div>
            </div>
        </section>

        <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Tezkor insightlar</h2>
            <div class="mt-5 space-y-5">
                @foreach ($teacherInsights as $insight)
                    @php $tone = $toneMap[$insight['tone']] ?? $toneMap['orange']; @endphp
                    <section class="rounded-lg {{ $tone['soft'] }} p-5 ring-1 ring-slate-200/80">
                        <div class="flex gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                <x-admin-icon :name="$insight['icon']" class="h-9 w-9" />
                            </div>
                            <div class="min-w-0">
                                <div class="text-base font-extrabold text-[#17213c]">{{ $insight['label'] }}</div>
                                <div class="mt-3 text-3xl font-extrabold text-[#101a36]">{{ number_format($insight['value']) }} <span class="text-lg">{{ $insight['suffix'] }}</span></div>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center gap-2 font-bold {{ $insight['tone'] === 'rose' ? 'text-rose-600' : 'text-orange-600' }}">
                                <x-admin-icon name="trend-up" class="h-4 w-4" />
                                {{ $insight['trend'] }}
                            </span>
                            <span class="font-medium text-[#52688d]">o'tgan oyga nisbatan</span>
                        </div>
                    </section>
                @endforeach
            </div>
        </aside>
    </div>
</x-admin-shell>

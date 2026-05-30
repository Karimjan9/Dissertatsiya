@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50', 'ring' => 'ring-blue-100'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50', 'ring' => 'ring-emerald-100'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50', 'ring' => 'ring-orange-100'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50', 'ring' => 'ring-rose-100'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'soft' => 'bg-violet-50', 'ring' => 'ring-violet-100'],
        'cyan' => ['icon' => 'text-cyan-600', 'bg' => 'from-cyan-50 to-cyan-100', 'soft' => 'bg-cyan-50', 'ring' => 'ring-cyan-100'],
    ];

    $riskClasses = [
        'low' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100',
        'medium' => 'bg-orange-50 text-orange-700 ring-1 ring-orange-100',
        'high' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100',
        'critical' => 'bg-rose-100 text-red-700 ring-1 ring-red-200',
    ];

    $recommendationClasses = [
        'blue' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-100',
        'violet' => 'bg-violet-50 text-violet-700 ring-1 ring-violet-100',
        'rose' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-100',
        'green' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100',
    ];

    $progressColor = fn (int $value): string => $value >= 80 ? 'bg-emerald-500' : ($value >= 60 ? 'bg-blue-500' : ($value >= 35 ? 'bg-orange-500' : 'bg-red-500'));
    $tabs = ['Barchasi', 'Faollar', 'Passivlar', 'Xavf ostidagilar', 'Progressi yuqori', 'Mentor kerak'];
    $totalStudents = $studentStats[0]['value'] ?? $studentRows->total();
@endphp

<x-admin-shell title="Talabalar" subtitle="Talabalarni aqlli monitoring qilish va boshqarish" active="students">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
        @foreach ($studentStats as $stat)
            @php
                $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                $isDown = ($stat['direction'] ?? 'up') === 'down';
                $isRed = ($stat['direction'] ?? 'up') === 'up-red';
                $isOrange = ($stat['direction'] ?? 'up') === 'up-orange';
            @endphp
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-center gap-5">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }} ring-8 {{ $tone['ring'] }}/50">
                        <x-admin-icon :name="$stat['icon']" class="h-9 w-9" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-extrabold text-[#17213c]">{{ $stat['label'] }}</div>
                        <div class="mt-3 flex items-end gap-1 text-3xl font-extrabold leading-none text-[#101a36]">
                            {{ number_format($stat['value']) }}
                            @isset($stat['suffix'])
                                <span class="text-2xl">{{ $stat['suffix'] }}</span>
                            @endisset
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-4 text-sm">
                    <span class="inline-flex items-center gap-2 font-extrabold {{ $isDown ? 'text-emerald-600' : ($isRed ? 'text-red-600' : ($isOrange ? 'text-orange-600' : 'text-emerald-600')) }}">
                        <x-admin-icon :name="$isDown ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-semibold text-[#7183a6]">o'tgan oyga nisbatan</span>
                </div>
            </section>
        @endforeach
    </div>

    <section class="mt-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="relative w-full xl:max-w-[560px]">
                <x-admin-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" />
                <input type="search" placeholder="Ism, email yoki ID bo'yicha qidirish" class="h-12 w-full rounded-lg border-slate-200 bg-white pl-12 text-base font-medium text-[#405987] shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button" class="inline-flex h-12 items-center gap-3 rounded-lg border border-slate-200 px-5 text-base font-extrabold text-[#243858] hover:bg-slate-50">
                    <x-admin-icon name="download" class="h-5 w-5" />
                    Eksport
                </button>
                <button type="button" class="inline-flex h-12 items-center gap-4 rounded-lg border border-slate-200 px-5 text-base font-extrabold text-[#243858] hover:bg-slate-50">
                    Bulk actions
                    <x-admin-icon name="chevron-down" class="h-5 w-5" />
                </button>
                <a href="{{ route('admin.users.create') }}" class="inline-flex h-12 items-center gap-3 rounded-lg bg-[#1683f7] px-6 text-base font-extrabold text-white shadow-sm shadow-blue-200 hover:bg-blue-700">
                    <x-admin-icon name="plus" class="h-5 w-5" />
                    Yangi talaba
                </a>
            </div>
        </div>

        <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
            @foreach (['Guruh', 'Kurs', 'Risk', 'Faollik', 'Progress'] as $filter)
                <button type="button" class="flex h-12 items-center justify-between rounded-lg border border-slate-200 px-4 text-left text-sm text-[#243858] hover:bg-slate-50">
                    <span>
                        <span class="block text-xs font-semibold text-[#7183a6]">{{ $filter }}</span>
                        <span class="font-extrabold">Barchasi</span>
                    </span>
                    <x-admin-icon name="chevron-down" class="h-5 w-5 text-[#405987]" />
                </button>
            @endforeach
        </div>
    </section>

    <div class="mt-5 grid gap-5 2xl:grid-cols-[minmax(0,1fr)_320px]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="px-5 pt-5">
                <h2 class="text-xl font-extrabold text-[#101a36]">Talabalar ro'yxati</h2>
                <div class="mt-5 flex gap-8 overflow-x-auto border-b border-slate-200 text-sm font-extrabold text-[#405987]">
                    @foreach ($tabs as $index => $tab)
                        <button type="button" class="whitespace-nowrap border-b-2 px-1 pb-4 {{ $index === 0 ? 'border-[#1683f7] text-[#1683f7]' : 'border-transparent hover:text-[#1683f7]' }}">
                            {{ $tab }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[1180px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-white text-left text-[#405987]">
                        <tr>
                            <th class="w-10 px-5 py-3"><input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"></th>
                            <th class="px-3 py-3 font-extrabold">Talaba</th>
                            <th class="px-3 py-3 font-extrabold">Guruh</th>
                            <th class="px-3 py-3 font-extrabold">Kurs</th>
                            <th class="px-3 py-3 font-extrabold">Progress</th>
                            <th class="px-3 py-3 font-extrabold">Oxirgi faollik</th>
                            <th class="px-3 py-3 font-extrabold">Topshiriqlar</th>
                            <th class="px-3 py-3 font-extrabold">Test o'rtachasi</th>
                            <th class="px-3 py-3 font-extrabold">Risk</th>
                            <th class="px-3 py-3 font-extrabold">Tavsiya</th>
                            <th class="px-3 py-3 text-center font-extrabold">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($studentRows as $row)
                            @php
                                $student = $row['student'];
                                $isDemo = ! ($student instanceof \App\Models\User);
                                $riskClass = $riskClasses[$row['risk']['key']] ?? $riskClasses['medium'];
                                $recommendationClass = $recommendationClasses[$row['recommendation']['key']] ?? $recommendationClasses['blue'];
                                $initials = str($student->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('');
                            @endphp
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-3"><input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"></td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-slate-200 text-sm font-extrabold text-[#0f2b46] ring-2 ring-blue-50">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ $isDemo ? '#' : route('admin.students.show', $student) }}" class="block truncate font-extrabold text-[#101a36] hover:text-[#1683f7]">{{ $student->name }}</a>
                                            <div class="truncate text-xs font-semibold text-[#52688d]">{{ $student->login ?? $student->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 font-semibold text-[#243858]">{{ $row['group'] }}</td>
                                <td class="px-3 py-3 font-semibold text-[#243858]">{{ $row['course'] }}</td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 font-extrabold text-[#243858]">{{ $row['progress'] }}%</span>
                                        <div class="h-2 w-24 rounded-full bg-slate-200">
                                            <div class="h-2 rounded-full {{ $progressColor($row['progress']) }}" style="width: {{ $row['progress'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 font-semibold text-[#243858]">{{ $row['last_activity'] }}</td>
                                <td class="px-3 py-3 font-extrabold text-[#243858]">{{ $row['tasks_done'] }}/{{ $row['tasks_total'] }}</td>
                                <td class="px-3 py-3 font-extrabold text-[#243858]">{{ $row['test_average'] }}%</td>
                                <td class="px-3 py-3">
                                    <span class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $riskClass }}">{{ $row['risk']['label'] }}</span>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $recommendationClass }}">{{ $row['recommendation']['label'] }}</span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex justify-center gap-3 text-[#405987]">
                                        <a href="{{ $isDemo ? '#' : route('admin.students.show', $student) }}" title="Ko'rish" class="transition hover:text-blue-600"><x-admin-icon name="eye" class="h-5 w-5" /></a>
                                        <a href="{{ $isDemo ? '#' : route('admin.users.edit', $student) }}" title="Tahrirlash" class="transition hover:text-blue-600"><x-admin-icon name="pencil" class="h-5 w-5" /></a>
                                        <button type="button" title="Xabar" class="transition hover:text-blue-600"><x-admin-icon name="message" class="h-5 w-5" /></button>
                                        <button type="button" title="Mentor" class="transition hover:text-blue-600"><x-admin-icon name="user-plus" class="h-5 w-5" /></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 text-sm font-semibold text-[#52688d] md:flex-row md:items-center md:justify-between">
                <span>Jami {{ number_format($totalStudents) }} talaba</span>
                <div class="flex items-center gap-3">
                    <button type="button" class="inline-flex h-10 items-center gap-3 rounded-lg border border-slate-200 px-4 font-extrabold text-[#243858] hover:bg-slate-50">
                        10 qator
                        <x-admin-icon name="chevron-down" class="h-4 w-4" />
                    </button>
                    {{ $studentRows->onEachSide(1)->links() }}
                </div>
            </div>
        </section>

        <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Tezkor insightlar</h2>
            <div class="mt-5 space-y-4">
                @foreach ($studentInsights as $insight)
                    @php
                        $tone = $toneMap[$insight['tone']] ?? $toneMap['blue'];
                        $isRed = ($insight['direction'] ?? 'up') === 'up-red';
                    @endphp
                    <section class="rounded-lg {{ $tone['soft'] }} p-5 ring-1 ring-slate-200/80">
                        <div class="flex items-center gap-5">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                <x-admin-icon :name="$insight['icon']" class="h-9 w-9" />
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-[#17213c]">{{ $insight['label'] }}</div>
                                <div class="mt-3 text-4xl font-extrabold leading-none text-[#101a36]">{{ number_format($insight['value']) }}</div>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center gap-2 font-extrabold {{ $isRed ? 'text-red-600' : 'text-emerald-600' }}">
                                <x-admin-icon name="trend-up" class="h-4 w-4" />
                                {{ $insight['trend'] }}
                            </span>
                            <span class="font-semibold text-[#7183a6]">o'tgan oyga nisbatan</span>
                        </div>
                    </section>
                @endforeach
            </div>
        </aside>
    </div>
</x-admin-shell>

@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'bar' => 'bg-[#1683f7]', 'dot' => 'bg-blue-600', 'soft' => 'bg-blue-50'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'bar' => 'bg-emerald-500', 'dot' => 'bg-emerald-500', 'soft' => 'bg-emerald-50'],
        'amber' => ['icon' => 'text-amber-500', 'bg' => 'from-amber-50 to-orange-100', 'bar' => 'bg-orange-500', 'dot' => 'bg-amber-500', 'soft' => 'bg-amber-50'],
        'violet' => ['icon' => 'text-violet-600', 'bg' => 'from-violet-50 to-violet-100', 'bar' => 'bg-violet-600', 'dot' => 'bg-violet-600', 'soft' => 'bg-violet-50'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'bar' => 'bg-rose-500', 'dot' => 'bg-rose-500', 'soft' => 'bg-rose-50'],
    ];

    $roleClass = match ($roleName) {
        \App\Models\Role::TEACHER => 'bg-violet-50 text-violet-700 ring-1 ring-violet-100',
        \App\Models\Role::ADMINISTRATOR, \App\Models\Role::SUPER_ADMIN => 'bg-cyan-50 text-cyan-700 ring-1 ring-cyan-100',
        default => 'bg-blue-50 text-blue-700 ring-1 ring-blue-100',
    };
    $statusClass = match ($user->status) {
        'blocked' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100',
        'inactive' => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
        default => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100',
    };

    $maxActivity = max($activityPoints);
    $pointStep = 420 / max(count($activityPoints) - 1, 1);
    $activityPointsSvg = collect($activityPoints)->map(function (int $value, int $index) use ($maxActivity, $pointStep): string {
        $x = 36 + ($index * $pointStep);
        $y = 190 - (($value / $maxActivity) * 140);

        return round($x, 1).','.round($y, 1);
    })->implode(' ');
    $activityArea = '36,208 '.$activityPointsSvg.' 456,208';
    $dateLabels = ['20 Apr', '27 Apr', '4 May', '11 May', '18 May'];
    $profileTabs = ['Umumiy', 'Progress', 'Topshiriqlar', 'Testlar', 'Faollik', 'Risk tahlili', 'Mentorlik', 'Tarix'];
    $courseName = $user->courses->first()?->title ?? 'Frontend Development';
    $safeMetricText = fn (array $metric): string => $metric['tone'] === 'amber' ? 'text-orange-500' : ($metric['tone'] === 'rose' ? 'text-rose-600' : ($metric['tone'] === 'violet' ? 'text-violet-600' : ($metric['tone'] === 'green' ? 'text-emerald-600' : 'text-[#1683f7]')));
@endphp

<x-admin-shell title="Foydalanuvchi profili" subtitle="Faollik, progress, risk tahlili va individual yordam" active="students">
    <div class="-mt-3 border-b border-slate-200">
        <div class="flex gap-10 overflow-x-auto text-base font-extrabold text-[#34476a]">
            @foreach ($profileTabs as $index => $tab)
                <button type="button" class="whitespace-nowrap border-b-2 px-2 pb-4 {{ $index === 0 ? 'border-[#1683f7] text-[#1683f7]' : 'border-transparent hover:text-[#1683f7]' }}">
                    {{ $tab }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="mt-6 grid gap-4 2xl:grid-cols-[430px_repeat(5,minmax(150px,1fr))_330px]">
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 2xl:col-span-2">
            <div class="grid gap-6 sm:grid-cols-[150px_minmax(0,1fr)]">
                <div class="flex h-40 w-40 items-center justify-center rounded-lg bg-gradient-to-br from-slate-200 to-blue-100 text-5xl font-extrabold text-[#0f2b46] shadow-inner ring-1 ring-slate-200">
                    {{ str($user->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-2xl font-extrabold text-[#101a36]">{{ $user->name }}</h2>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <span class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-extrabold {{ $roleClass }}">
                            <x-admin-icon name="student" class="h-4 w-4" />
                            {{ $roleLabel }}
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-extrabold {{ $statusClass }}">
                            <span class="h-2 w-2 rounded-full bg-current"></span>
                            {{ str($user->status)->headline() }}
                        </span>
                    </div>

                    <div class="mt-6 space-y-3 text-sm font-semibold text-[#405987]">
                        <div class="flex items-center gap-3"><x-admin-icon name="mail" class="h-5 w-5" /> {{ $user->email ?? $user->login.'@email.uz' }}</div>
                        <div class="flex items-center gap-3"><x-admin-icon name="phone" class="h-5 w-5" /> {{ $user->phone ?? '+998 90 123 45 67' }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 text-sm font-semibold text-[#243858] sm:grid-cols-2">
                <div class="flex items-center gap-3"><x-admin-icon name="id-card" class="h-5 w-5 text-[#405987]" /> <span class="w-32 text-[#52688d]">Talaba ID</span> {{ str_pad((string) $user->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="flex items-center gap-3"><x-admin-icon name="group" class="h-5 w-5 text-[#405987]" /> <span class="w-32 text-[#52688d]">Guruh</span> {{ $groupName }}</div>
                <div class="flex items-center gap-3"><x-admin-icon name="book" class="h-5 w-5 text-[#405987]" /> <span class="w-32 text-[#52688d]">Kurs</span> {{ $courseName }}</div>
                <div class="flex items-center gap-3"><x-admin-icon name="calendar" class="h-5 w-5 text-[#405987]" /> <span class="w-32 text-[#52688d]">Qo'shilgan sana</span> {{ $user->created_at?->format('Y-m-d') }}</div>
            </div>
        </section>

        @foreach ($profileMetrics as $metric)
            @php $tone = $toneMap[$metric['tone']] ?? $toneMap['blue']; @endphp
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <div class="flex h-full flex-col justify-between">
                    <div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                            <x-admin-icon :name="$metric['icon']" class="h-8 w-8" />
                        </div>
                        <div class="mt-5 text-base font-semibold text-[#405987]">{{ $metric['label'] }}</div>
                        <div class="mt-5 flex items-end gap-1">
                            <span class="text-4xl font-extrabold leading-none {{ $safeMetricText($metric) }}">{{ $metric['value'] }}</span>
                            <span class="pb-1 text-xl font-extrabold text-[#405987]">{{ $metric['suffix'] }}</span>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="h-2 rounded-full bg-slate-200">
                            <div class="h-2 rounded-full {{ $tone['bar'] }}" style="width: {{ $metric['bar'] }}%"></div>
                        </div>
                        <div class="mt-4 w-fit rounded-lg {{ $tone['soft'] }} px-3 py-1.5 text-sm font-extrabold {{ $tone['icon'] }}">{{ $metric['sub'] }}</div>
                    </div>
                </div>
            </section>
        @endforeach

        <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-lg font-extrabold text-[#101a36]">Tavsiya</h2>
            <div class="mt-5 space-y-3">
                @foreach ($profileRecommendations as $recommendation)
                    <button type="button" class="flex h-12 w-full items-center justify-between rounded-lg border border-slate-200 px-4 text-left text-sm font-extrabold text-[#243858] transition hover:border-blue-200 hover:bg-blue-50">
                        <span class="flex min-w-0 items-center gap-3">
                            <x-admin-icon :name="$recommendation['icon']" class="h-5 w-5 shrink-0 text-[#1683f7]" />
                            <span class="truncate">{{ $recommendation['label'] }}</span>
                        </span>
                        <x-admin-icon name="arrow-right" class="h-4 w-4 shrink-0 text-[#405987]" />
                    </button>
                @endforeach
                <div class="rounded-lg border border-orange-100 bg-orange-50 px-4 py-4 text-sm font-extrabold text-orange-700">
                    <span class="flex items-center gap-3">
                        <x-admin-icon name="warning" class="h-6 w-6" />
                        Oxirgi 7 kunda faolligi pasaygan
                    </span>
                </div>
            </div>
        </aside>
    </div>

    <div class="mt-4 grid gap-4 2xl:grid-cols-[380px_minmax(0,1fr)_340px_400px]">
        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-lg font-extrabold text-[#101a36]">Faollik timeline</h2>
            <div class="relative mt-6 space-y-7">
                <div class="absolute bottom-6 left-[18px] top-3 w-px bg-slate-200"></div>
                @foreach ($timeline as $event)
                    @php $tone = $toneMap[$event['tone']] ?? $toneMap['blue']; @endphp
                    <div class="relative flex items-center gap-5">
                        <span class="z-10 h-3 w-3 rounded-full {{ $tone['dot'] }} ring-4 ring-white"></span>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                            <x-admin-icon :name="$event['icon']" class="h-6 w-6" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-base font-extrabold text-[#101a36]">{{ $event['title'] }}{{ filled($event['text'] ?? '') ? ' - '.$event['text'] : '' }}</div>
                        </div>
                        <div class="w-24 text-right text-sm font-semibold text-[#52688d]">{{ $event['meta'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-extrabold text-[#101a36]">Oxirgi 30 kun faolligi</h2>
                <button type="button" class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 px-3 text-sm font-semibold text-[#405987] hover:bg-slate-50">
                    Oxirgi 30 kun
                    <x-admin-icon name="chevron-down" class="h-4 w-4" />
                </button>
            </div>

            <svg class="mt-4 h-64 w-full" viewBox="0 0 500 250" fill="none" preserveAspectRatio="none" aria-hidden="true">
                @foreach ([38, 80, 122, 164, 208] as $lineY)
                    <path d="M36 {{ $lineY }}H468" stroke="#dbe5f1" stroke-dasharray="4 4"/>
                @endforeach
                <path d="M36 208H468" stroke="#cbd5e1"/>
                <path d="M36 30V208" stroke="#edf2f7"/>
                <path d="M{{ $activityArea }}" fill="url(#studentProfileActivityArea)"/>
                <polyline points="{{ $activityPointsSvg }}" fill="none" stroke="#1683f7" stroke-width="3"/>
                @foreach ($activityPoints as $index => $value)
                    @php
                        $x = 36 + ($index * $pointStep);
                        $y = 190 - (($value / $maxActivity) * 140);
                    @endphp
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="#fff" stroke="#1683f7" stroke-width="3"/>
                @endforeach
                <defs>
                    <linearGradient id="studentProfileActivityArea" x1="0" y1="40" x2="0" y2="210" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#1683f7" stop-opacity=".20"/>
                        <stop offset="1" stop-color="#1683f7" stop-opacity=".03"/>
                    </linearGradient>
                </defs>
            </svg>
            <div class="grid grid-cols-5 text-center text-sm font-semibold text-[#52688d]">
                @foreach ($dateLabels as $label)
                    <span>{{ $label }}</span>
                @endforeach
            </div>
        </section>

        <div class="space-y-4">
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-lg font-extrabold text-[#101a36]">O'quv yo'li</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($learningProgress as $progress)
                        @php $bar = $progress['value'] >= 80 ? 'bg-emerald-500' : ($progress['value'] >= 60 ? 'bg-[#1683f7]' : ($progress['value'] >= 35 ? 'bg-violet-600' : 'bg-orange-500')); @endphp
                        <div class="grid grid-cols-[90px_minmax(0,1fr)_48px] items-center gap-3">
                            <span class="text-sm font-extrabold text-[#243858]">{{ $progress['label'] }}</span>
                            <span class="h-2 rounded-full bg-slate-200">
                                <span class="block h-2 rounded-full {{ $bar }}" style="width: {{ $progress['value'] }}%"></span>
                            </span>
                            <span class="text-right text-sm font-extrabold text-[#101a36]">{{ $progress['value'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-lg font-extrabold text-[#101a36]">Mentor izohi</h2>
                <div class="mt-4 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-admin-icon name="user-plus" class="h-7 w-7" />
                    </span>
                    <div>
                        <div class="font-extrabold text-[#101a36]">{{ $mentorNote['mentor'] }}</div>
                        <div class="text-xs font-semibold text-[#52688d]">{{ $mentorNote['role'] }}</div>
                    </div>
                </div>
                <p class="mt-4 text-sm font-medium leading-6 text-[#243858]">{{ $mentorNote['text'] }}</p>
                <div class="mt-5 text-sm font-semibold text-[#7183a6]">{{ $mentorNote['date'] }}</div>
            </section>
        </div>

        <div class="space-y-4">
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <h2 class="text-lg font-extrabold text-[#101a36]">Risk sabablari</h2>
                <div class="mt-5 space-y-4">
                    @foreach (array_slice($riskReasons, 0, 4) as $reason)
                        <div class="flex items-center gap-3 text-sm font-extrabold text-[#243858]">
                            <x-admin-icon name="warning" class="h-5 w-5 shrink-0 text-orange-500" />
                            <span>{{ $reason }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
                <div class="p-5">
                    <h2 class="text-lg font-extrabold text-[#101a36]">Qurilmalar va xavfsizlik</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[360px] w-full text-sm">
                        <thead class="text-left text-xs font-extrabold text-[#405987]">
                            <tr>
                                <th class="px-5 pb-3">Qurilma</th>
                                <th class="px-3 pb-3">Joylashuv</th>
                                <th class="px-5 pb-3">Holat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach (array_slice($devices, 0, 2) as $device)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <x-admin-icon :name="$loop->first ? 'monitor' : 'smartphone'" class="h-6 w-6 text-[#405987]" />
                                            <div>
                                                <div class="font-extrabold text-[#243858]">{{ $device['device'] }}</div>
                                                <div class="text-xs font-semibold text-[#7183a6]">{{ $device['ip'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-4 font-semibold text-[#243858]">{{ $device['platform'] }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-2 font-extrabold text-emerald-600">
                                            <x-admin-icon name="shield" class="h-5 w-5" />
                                            {{ $device['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="#" class="flex h-12 items-center justify-center gap-2 border-t border-slate-200 text-sm font-extrabold text-[#1683f7] hover:bg-blue-50">
                    Barcha qurilmalar ({{ count($devices) }})
                    <x-admin-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </section>
        </div>
    </div>
</x-admin-shell>

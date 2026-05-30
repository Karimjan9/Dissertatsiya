@php
    $toneMap = [
        'blue' => ['icon' => 'text-blue-600', 'bg' => 'from-blue-50 to-blue-100', 'soft' => 'bg-blue-50'],
        'green' => ['icon' => 'text-emerald-600', 'bg' => 'from-emerald-50 to-green-100', 'soft' => 'bg-emerald-50'],
        'orange' => ['icon' => 'text-orange-500', 'bg' => 'from-orange-50 to-orange-100', 'soft' => 'bg-orange-50'],
        'amber' => ['icon' => 'text-amber-500', 'bg' => 'from-amber-50 to-orange-100', 'soft' => 'bg-amber-50'],
        'rose' => ['icon' => 'text-rose-600', 'bg' => 'from-rose-50 to-rose-100', 'soft' => 'bg-rose-50'],
    ];

    $roleClasses = [
        'student' => 'bg-blue-100 text-blue-700',
        'teacher' => 'bg-violet-100 text-violet-700',
        'administrator' => 'bg-cyan-100 text-cyan-700',
        'super_admin' => 'bg-cyan-100 text-cyan-700',
    ];

    $statusClasses = [
        'active' => 'bg-emerald-100 text-emerald-700',
        'inactive' => 'bg-slate-100 text-slate-600',
        'blocked' => 'bg-rose-100 text-rose-700',
        'pending' => 'bg-orange-100 text-orange-700',
    ];

    $tabs = ['Barchasi', 'Talabalar', "O'qituvchilar", 'Adminlar', 'Passivlar', 'Xavf ostidagilar'];
@endphp

<x-admin-shell title="Foydalanuvchilar" subtitle="Foydalanuvchilarni aqlli boshqarish va monitoring" active="users">
    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
    @endif

    @error('user')
        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">{{ $message }}</div>
    @enderror

    <div class="grid gap-4 xl:grid-cols-5">
        @foreach ($userStats as $stat)
            @php
                $tone = $toneMap[$stat['tone']] ?? $toneMap['blue'];
                $isDown = $stat['direction'] === 'down';
            @endphp
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
                <div class="flex items-center gap-5">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                        <x-admin-icon :name="$stat['icon']" class="h-9 w-9" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-extrabold text-[#17213c]">{{ $stat['label'] }}</div>
                        <div class="mt-3 text-3xl font-extrabold text-[#101a36]">{{ number_format($stat['value']) }}</div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm">
                    <span class="inline-flex items-center gap-2 font-bold {{ $isDown ? 'text-orange-600' : 'text-emerald-600' }}">
                        <x-admin-icon :name="$isDown ? 'trend-down' : 'trend-up'" class="h-4 w-4" />
                        {{ $stat['trend'] }}
                    </span>
                    <span class="font-medium text-slate-500">o'tgan oyga nisbatan</span>
                </div>
            </div>
        @endforeach
    </div>

    <section class="mt-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/70">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div class="relative w-full xl:max-w-[405px]">
                <x-admin-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" />
                <input type="search" placeholder="Ism, email yoki ID bo'yicha qidirish" class="h-11 w-full rounded-lg border-slate-200 pl-12 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button" class="inline-flex h-11 items-center gap-3 rounded-lg border border-slate-200 px-5 text-sm font-bold text-[#243858] hover:bg-slate-50">
                    <x-admin-icon name="download" class="h-5 w-5" />
                    Eksport
                </button>
                <button type="button" class="inline-flex h-11 items-center gap-3 rounded-lg border border-slate-200 px-5 text-sm font-bold text-[#243858] hover:bg-slate-50">
                    Bulk actions
                    <x-admin-icon name="chevron-down" class="h-4 w-4" />
                </button>
                <a href="{{ route('admin.users.create') }}" class="inline-flex h-11 items-center gap-3 rounded-lg bg-[#1683f7] px-5 text-sm font-bold text-white shadow-sm hover:bg-blue-700">
                    <x-admin-icon name="plus" class="h-5 w-5" />
                    Yangi foydalanuvchi
                </a>
            </div>
        </div>

        <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
            @foreach (['Rol', 'Status', 'Guruh', 'Oxirgi faollik', 'Risk darajasi'] as $filter)
                <button type="button" class="flex h-11 items-center justify-between rounded-lg border border-slate-200 px-4 text-sm text-[#243858] hover:bg-slate-50">
                    <span class="font-extrabold">{{ $filter }}</span>
                    <span class="flex items-center gap-6 font-medium text-[#52688d]">
                        Barchasi
                        <x-admin-icon name="chevron-down" class="h-4 w-4" />
                    </span>
                </button>
            @endforeach
        </div>
    </section>

    <div class="mt-4 grid gap-4 2xl:grid-cols-[minmax(0,1fr)_320px]">
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
            <div class="border-b border-slate-200 px-5 pt-5">
                <h2 class="text-xl font-extrabold text-[#101a36]">Foydalanuvchilar ro'yxati</h2>
                <div class="mt-4 flex gap-8 overflow-x-auto text-sm font-bold text-[#34476a]">
                    @foreach ($tabs as $index => $tab)
                        <button type="button" class="whitespace-nowrap border-b-2 px-2 pb-3 {{ $index === 0 ? 'border-[#1683f7] text-[#1683f7]' : 'border-transparent hover:text-[#1683f7]' }}">
                            {{ $tab }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[1120px] w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-white">
                        <tr class="text-left text-[#17213c]">
                            <th class="w-10 px-5 py-3">
                                <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-3 py-3 font-extrabold">Foydalanuvchi</th>
                            <th class="px-3 py-3 font-extrabold">Rol</th>
                            <th class="px-3 py-3 font-extrabold">Status</th>
                            <th class="px-3 py-3 font-extrabold">Oxirgi faollik</th>
                            <th class="px-3 py-3 font-extrabold">Guruh</th>
                            <th class="px-3 py-3 font-extrabold">O'qish holati</th>
                            <th class="px-3 py-3 font-extrabold">Ishonchlilik balli</th>
                            <th class="px-3 py-3 font-extrabold">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($users as $user)
                            @php
                                $roleName = $user->primaryRole?->name ?? $user->roles->first()?->name ?? 'student';
                                $roleLabel = $user->primaryRole?->label ?? $user->roles->first()?->label ?? str($roleName)->headline();
                                $groupName = $user->groups->first()?->name ?? '-';
                                $risk = $user->latestRiskScore;
                                $riskScore = $risk?->score ?? match ($user->status) {
                                    'blocked' => 78,
                                    'inactive' => 52,
                                    default => max(0, 18 - ($user->id % 12)),
                                };
                                $trustScore = max(0, 100 - $riskScore);
                                $studyStatus = match (true) {
                                    $riskScore >= 70 => ['label' => 'Kursni tark etish xavfi yuqori', 'class' => 'bg-rose-100 text-rose-700'],
                                    $riskScore >= 50 => ['label' => 'Topshiriq bajarmayapti', 'class' => 'bg-orange-100 text-orange-700'],
                                    $riskScore >= 35 => ['label' => 'Kam faol', 'class' => 'bg-amber-100 text-amber-700'],
                                    default => ['label' => 'Normal', 'class' => 'bg-emerald-100 text-emerald-700'],
                                };
                                $barColor = $trustScore < 40 ? 'bg-rose-500' : ($trustScore < 60 ? 'bg-orange-500' : 'bg-emerald-500');
                                $avatarTone = ['from-blue-100 to-slate-200', 'from-rose-100 to-orange-100', 'from-emerald-100 to-cyan-100', 'from-violet-100 to-blue-100'][$loop->index % 4];
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $avatarTone }} text-sm font-extrabold text-[#0f2b46]">
                                            {{ str($user->name)->substr(0, 1)->upper() }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $user) }}" class="font-extrabold text-[#101a36] hover:text-[#1683f7]">{{ $user->name }}</a>
                                            <div class="text-xs font-medium text-[#52688d]">{{ $user->login }}</div>
                                            <div class="text-xs font-medium text-[#52688d]">ID: {{ str_pad((string) $user->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $roleClasses[$roleName] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $roleLabel }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-bold {{ $statusClasses[$user->status] ?? 'bg-orange-100 text-orange-700' }}">
                                        <span class="h-2 w-2 rounded-full bg-current"></span>
                                        {{ str($user->status)->headline() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center gap-2 font-semibold text-[#17213c]">
                                        {{ $user->updated_at?->diffForHumans() ?? '-' }}
                                        <span class="h-2 w-2 rounded-full {{ $user->status === 'active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    </span>
                                </td>
                                <td class="px-3 py-3 font-semibold text-[#17213c]">{{ $groupName }}</td>
                                <td class="px-3 py-3">
                                    <span class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $studyStatus['class'] }}">{{ $studyStatus['label'] }}</span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 font-extrabold text-[#17213c]">{{ $trustScore }}</span>
                                        <div class="h-1.5 w-24 rounded-full bg-slate-200">
                                            <div class="h-1.5 rounded-full {{ $barColor }}" style="width: {{ $trustScore }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-4 text-[#405987]">
                                        <a href="{{ route('admin.users.show', $user) }}" class="hover:text-blue-600" title="Ko'rish"><x-admin-icon name="eye" class="h-5 w-5" /></a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="hover:text-blue-600" title="Tahrirlash"><x-admin-icon name="pencil" class="h-5 w-5" /></a>
                                        <a href="#" class="hover:text-blue-600" title="Xabar"><x-admin-icon name="message" class="h-5 w-5" /></a>
                                        <a href="#" class="hover:text-rose-600" title="Bloklash"><x-admin-icon name="ban" class="h-5 w-5" /></a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-12 text-center text-sm font-semibold text-slate-500">Foydalanuvchilar hali yo'q.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-4 text-sm font-medium text-[#52688d] md:flex-row md:items-center md:justify-between">
                <span>Jami {{ number_format($users->total()) }} foydalanuvchi</span>
                <div class="flex items-center gap-2">
                    <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 font-bold text-[#243858]">10 qator</button>
                    {{ $users->onEachSide(1)->links() }}
                </div>
            </div>
        </section>

        <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70">
            <h2 class="text-xl font-extrabold text-[#101a36]">Tezkor insightlar</h2>
            <div class="mt-5 space-y-4">
                @foreach ($userInsights as $insight)
                    @php $tone = $toneMap[$insight['tone']] ?? $toneMap['green']; @endphp
                    <div class="rounded-lg {{ $tone['soft'] }} p-5 ring-1 ring-slate-200/70">
                        <div class="flex items-start gap-5">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $tone['bg'] }} {{ $tone['icon'] }}">
                                <x-admin-icon :name="$insight['icon']" class="h-9 w-9" />
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-[#17213c]">{{ $insight['label'] }}</div>
                                <div class="mt-3 text-3xl font-extrabold text-[#101a36]">{{ number_format($insight['value']) }}</div>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center gap-2 font-bold {{ $insight['tone'] === 'rose' ? 'text-rose-600' : ($insight['tone'] === 'amber' ? 'text-orange-600' : 'text-emerald-600') }}">
                                <x-admin-icon name="trend-up" class="h-4 w-4" />
                                {{ $insight['trend'] }}
                            </span>
                            <span class="font-medium text-slate-500">{{ $insight['meta'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
</x-admin-shell>

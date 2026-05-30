@php
    $selectedGroupIds = collect(old('group_ids', $selectedGroupIds ?? []))->map(fn ($id) => (int) $id)->all();
    $currentRoleId = (int) old('role_id', isset($user) ? ($user->role_id ?? $user->roles->first()?->id ?? 0) : 0);
    $currentStatus = old('status', $user->status ?? 'active');
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Ism" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="login" value="Login" />
        <x-text-input id="login" name="login" type="text" class="mt-1 block w-full" :value="old('login', $user->login ?? '')" required autocomplete="username" />
        <x-input-error :messages="$errors->get('login')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" value="Parol" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
        @isset($user)
            <p class="mt-2 text-xs text-gray-500">Parolni o'zgartirmasangiz, bo'sh qoldiring.</p>
        @endisset
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Parolni tasdiqlash" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    </div>

    <div>
        <x-input-label for="role_id" value="Rol" />
        <select id="role_id" name="role_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="">Rol tanlang</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected($currentRoleId === $role->id)>{{ $role->label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('role_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="active" @selected($currentStatus === 'active')>active</option>
            <option value="inactive" @selected($currentStatus === 'inactive')>inactive</option>
            <option value="pending" @selected($currentStatus === 'pending')>pending</option>
            <option value="blocked" @selected($currentStatus === 'blocked')>blocked</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="group_ids" value="Guruhlar" />
    <select id="group_ids" name="group_ids[]" multiple class="mt-1 block min-h-32 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @foreach ($groups as $group)
            <option value="{{ $group->id }}" @selected(in_array($group->id, $selectedGroupIds, true))>{{ $group->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('group_ids')" class="mt-2" />
</div>

<div class="mt-8 flex items-center justify-end gap-3">
    <a href="{{ route('admin.users.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Bekor qilish</a>
    <x-primary-button>Saqlash</x-primary-button>
</div>

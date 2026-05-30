<?php

namespace App\Services\AdminLab;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementService
{
    /**
     * @param array<string, mixed> $data
     * @param array<int, int> $groupIds
     */
    public function create(array $data, array $groupIds = []): User
    {
        $user = User::query()->create([
            'name' => $data['name'],
            'login' => $data['login'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'status' => $data['status'],
        ]);

        $user->roles()->sync([$data['role_id']]);
        $user->groups()->sync($groupIds);

        return $user;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<int, int> $groupIds
     */
    public function update(User $user, array $data, array $groupIds = []): User
    {
        $user->fill(collect($data)->except(['password', 'group_ids'])->all());

        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $user->roles()->sync([$data['role_id']]);
        $user->groups()->sync($groupIds);

        return $user;
    }
}

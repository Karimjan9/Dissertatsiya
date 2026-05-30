<?php

namespace App\Services;

use App\Models\LoginAttempt;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Models\UserDevice;
use App\Models\UserStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserActivityService
{
    /**
     * @param array<string, mixed> $properties
     */
    public function log(?User $user, string $action, ?Request $request = null, ?User $causer = null, ?string $description = null, array $properties = []): UserActivityLog
    {
        return UserActivityLog::query()->create([
            'user_id' => $user?->id,
            'causer_id' => $causer?->id,
            'action' => $action,
            'ip_address' => $request?->ip(),
            'device' => $this->deviceName($request),
            'browser' => $this->browserName($request),
            'description' => $description,
            'properties' => $properties,
            'created_at' => now(),
        ]);
    }

    public function recordLoginAttempt(string $login, bool $successful, ?User $user, Request $request, ?string $failureReason = null): LoginAttempt
    {
        return LoginAttempt::query()->create([
            'user_id' => $user?->id,
            'login' => Str::lower($login),
            'successful' => $successful,
            'ip_address' => $request->ip(),
            'device' => $this->deviceName($request),
            'browser' => $this->browserName($request),
            'failure_reason' => $failureReason,
            'attempted_at' => now(),
        ]);
    }

    public function rememberDevice(User $user, Request $request): UserDevice
    {
        $fingerprint = sha1(($request->userAgent() ?: 'unknown').'|'.($request->ip() ?: 'unknown'));

        return UserDevice::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'fingerprint_hash' => $fingerprint,
            ],
            [
                'device_name' => $this->deviceName($request),
                'device_type' => str_contains(Str::lower($request->userAgent() ?? ''), 'mobile') ? 'mobile' : 'desktop',
                'browser' => $this->browserName($request),
                'platform' => $this->platformName($request),
                'ip_address' => $request->ip(),
                'last_used_at' => now(),
                'trusted' => true,
                'meta' => [
                    'user_agent' => $request->userAgent(),
                ],
            ],
        );
    }

    public function changeStatus(User $user, string $newStatus, ?User $causer, ?Request $request, string $reason, ?string $note = null): UserStatusHistory
    {
        $oldStatus = $user->status;

        $user->forceFill(['status' => $newStatus])->save();

        $history = UserStatusHistory::query()->create([
            'user_id' => $user->id,
            'changed_by' => $causer?->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'reason' => $reason,
            'note' => $note,
            'meta' => [
                'ip' => $request?->ip(),
            ],
            'created_at' => now(),
        ]);

        $this->log(
            user: $user,
            action: $newStatus === 'blocked' ? 'blocked' : 'status_changed',
            request: $request,
            causer: $causer,
            description: $reason,
            properties: [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note,
            ],
        );

        return $history;
    }

    private function deviceName(?Request $request): ?string
    {
        if (! $request) {
            return null;
        }

        return str($request->userAgent() ?: 'Unknown device')->limit(120)->toString();
    }

    private function browserName(?Request $request): ?string
    {
        $agent = Str::lower($request?->userAgent() ?? '');

        return match (true) {
            str_contains($agent, 'edg') => 'Edge',
            str_contains($agent, 'chrome') => 'Chrome',
            str_contains($agent, 'firefox') => 'Firefox',
            str_contains($agent, 'safari') => 'Safari',
            default => 'Unknown',
        };
    }

    private function platformName(?Request $request): ?string
    {
        $agent = Str::lower($request?->userAgent() ?? '');

        return match (true) {
            str_contains($agent, 'windows') => 'Windows',
            str_contains($agent, 'android') => 'Android',
            str_contains($agent, 'iphone') || str_contains($agent, 'ipad') => 'iOS',
            str_contains($agent, 'mac') => 'macOS',
            str_contains($agent, 'linux') => 'Linux',
            default => 'Unknown',
        };
    }
}

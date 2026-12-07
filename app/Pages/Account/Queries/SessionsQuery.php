<?php

declare(strict_types=1);

namespace App\Pages\Account\Queries;

use App\Pages\Account\Support\UserAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SessionsQuery
{
    public static function isAvailable(): bool
    {
        return config('session.driver') === 'database';
    }

    /**
     * @return list<array{device: string, browser: string, platform: string, ip: ?string, lastActiveAt: string, isCurrent: bool}>|null
     */
    public function forUser(Request $request): ?array
    {
        if (! self::isAvailable()) {
            return null;
        }

        return DB::connection(config('session.connection'))
            ->table((string) config('session.table', 'sessions'))
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->getTimestamp())
            ->orderByDesc('last_activity')
            ->get()
            ->map(function (object $session) use ($request): array {
                $agent = UserAgent::parse((string) $session->user_agent);

                return [
                    'device' => $agent->device,
                    'browser' => $agent->browser,
                    'platform' => $agent->platform,
                    'ip' => $session->ip_address,
                    'lastActiveAt' => Carbon::createFromTimestamp($session->last_activity)->toIso8601String(),
                    'isCurrent' => $session->id === $request->session()->getId(),
                ];
            })
            ->sortByDesc('isCurrent')
            ->values()
            ->all();
    }
}

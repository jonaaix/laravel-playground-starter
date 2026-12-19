<?php

declare(strict_types=1);

namespace App\Pages\Account\Writers;

use App\Pages\Account\Queries\SessionsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SessionsWriter
{
    public function signOutOthers(Request $request, string $password): void
    {
        Auth::logoutOtherDevices($password);

        $request->session()->put('password_hash_'.Auth::getDefaultDriver(), $request->user()->getAuthPassword());

        if (! SessionsQuery::isAvailable()) {
            return;
        }

        DB::connection(config('session.connection'))
            ->table((string) config('session.table', 'sessions'))
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->where('id', '!=', $request->session()->getId())
            ->delete();
    }
}

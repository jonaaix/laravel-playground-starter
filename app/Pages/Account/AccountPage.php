<?php

declare(strict_types=1);

namespace App\Pages\Account;

use App\Pages\Account\Queries\SessionsQuery;
use App\Shell\Page;
use Illuminate\Http\Request;

class AccountPage extends Page
{
    public function __construct(private readonly SessionsQuery $sessions) {}

    public static function title(): string
    {
        return __('Account');
    }

    public static function icon(): string
    {
        return 'o-user-circle';
    }

    /**
     * @return array<string, mixed>
     */
    public function props(Request $request): array
    {
        $user = $request->user();

        return [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
            'twoFactor' => [
                'enabled' => $user->hasEnabledTwoFactorAuthentication(),
            ],
            'sessions' => $this->sessions->forUser($request),
            'status' => $request->session()->get('status'),
            'urls' => [
                'profile' => route('user-profile-information.update'),
                'password' => route('user-password.update'),
                'confirmPassword' => route('password.confirm.store'),
                'twoFactorEnable' => route('two-factor.enable'),
                'twoFactorConfirm' => route('two-factor.confirm'),
                'twoFactorDisable' => route('two-factor.disable'),
                'twoFactorQrCode' => route('two-factor.qr-code'),
                'twoFactorSecretKey' => route('two-factor.secret-key'),
                'twoFactorRecoveryCodes' => route('two-factor.recovery-codes'),
                'twoFactorRegenerateRecoveryCodes' => route('two-factor.regenerate-recovery-codes'),
                'otherSessions' => route(static::routeName().'.sessions.destroy'),
            ],
        ];
    }
}

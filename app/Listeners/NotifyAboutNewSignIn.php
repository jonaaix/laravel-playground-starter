<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Notifications\NewSignInNotification;
use App\Pages\Account\Support\UserAgent;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class NotifyAboutNewSignIn
{
    private const int REMEMBER_MINUTES = 60 * 24 * 365 * 5;

    public function __construct(private readonly Request $request) {}

    public static function cookieName(User $user): string
    {
        return 'known_device_'.$user->getKey();
    }

    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $isKnownDevice = $this->request->hasCookie(self::cookieName($user));

        Cookie::queue(self::cookieName($user), '1', self::REMEMBER_MINUTES);

        if ($isKnownDevice || $user->wasRecentlyCreated) {
            return;
        }

        $user->notify(new NewSignInNotification(UserAgent::parse((string) $this->request->userAgent()), $this->request->ip()));
    }
}

<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Notifications\UserRegisteredNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Notification;

class NotifyAboutRegistration
{
    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        Notification::send(
            User::query()->where('is_disabled', false)->whereKeyNot($event->user->getKey())->get(),
            new UserRegisteredNotification($event->user),
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Notifications\Channels;

use Illuminate\Notifications\Channels\BroadcastChannel;
use Illuminate\Notifications\Notification;
use Throwable;

class FailSafeBroadcastChannel extends BroadcastChannel
{
    public function send($notifiable, Notification $notification): ?array
    {
        try {
            return parent::send($notifiable, $notification);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }
}

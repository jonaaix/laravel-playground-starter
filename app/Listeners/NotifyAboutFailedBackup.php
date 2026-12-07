<?php

declare(strict_types=1);

namespace App\Listeners;

use Aaix\LaravelEasyBackups\Events\BackupFailed;
use App\Models\User;
use App\Notifications\BackupFailedNotification;
use Illuminate\Support\Facades\Notification;

class NotifyAboutFailedBackup
{
    public function handle(BackupFailed $event): void
    {
        Notification::send(
            User::query()->where('is_disabled', false)->get(),
            new BackupFailedNotification($event->exception->getMessage()),
        );
    }
}

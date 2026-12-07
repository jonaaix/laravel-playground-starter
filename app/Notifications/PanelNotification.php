<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Notifications\Channels\FailSafeBroadcastChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

abstract class PanelNotification extends Notification implements ShouldQueue
{
    use Queueable;

    abstract protected function title(): string;

    abstract protected function icon(): string;

    protected function body(): ?string
    {
        return null;
    }

    protected function url(): ?string
    {
        return null;
    }

    public static function canBroadcast(): bool
    {
        return filled(config('broadcasting.connections.'.config('broadcasting.default').'.key'));
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return self::canBroadcast() ? ['database', FailSafeBroadcastChannel::class] : ['database'];
    }

    /**
     * @return array{title: string, body: ?string, icon: string, url: ?string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title(),
            'body' => $this->body(),
            'icon' => $this->icon(),
            'url' => $this->url(),
        ];
    }
}

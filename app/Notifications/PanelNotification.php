<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Notification;

abstract class PanelNotification extends Notification
{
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

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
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

<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Support\Str;

class BackupFailedNotification extends PanelNotification
{
    private const int REASON_LENGTH = 140;

    public function __construct(private readonly string $reason) {}

    protected function title(): string
    {
        return __('Backup failed');
    }

    protected function body(): string
    {
        return Str::limit($this->reason, self::REASON_LENGTH);
    }

    protected function icon(): string
    {
        return 'o-exclamation-triangle';
    }

    protected function url(): string
    {
        return route('module-links.open', ['moduleRef' => 'log-viewer.index']);
    }
}

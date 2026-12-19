<?php

declare(strict_types=1);

namespace App\Notifications;

class BackupFailedNotification extends PanelNotification
{
    protected function title(): string
    {
        return __('Backup failed');
    }

    protected function body(): string
    {
        return __('Details are in the log.');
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

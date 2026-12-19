<?php

namespace Tests\Fixtures\Notifications;

use App\Notifications\PanelNotification;

class TestPanelNotification extends PanelNotification
{
    protected function title(): string
    {
        return 'Test';
    }

    protected function icon(): string
    {
        return 'o-bell';
    }
}

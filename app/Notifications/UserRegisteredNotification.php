<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use App\Pages\Users\UsersPage;

class UserRegisteredNotification extends PanelNotification
{
    public function __construct(private readonly User $registered) {}

    protected function title(): string
    {
        return __('New user registered');
    }

    protected function body(): string
    {
        return $this->registered->name.' · '.$this->registered->email;
    }

    protected function icon(): string
    {
        return 'o-user-plus';
    }

    protected function url(): string
    {
        return UsersPage::url(['q' => $this->registered->email]);
    }
}

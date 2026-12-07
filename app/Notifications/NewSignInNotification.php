<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Pages\Account\AccountPage;
use App\Pages\Account\Support\UserAgent;

class NewSignInNotification extends PanelNotification
{
    public function __construct(
        private readonly UserAgent $agent,
        private readonly ?string $ip,
    ) {}

    protected function title(): string
    {
        return __('New sign-in to your account');
    }

    protected function body(): string
    {
        return implode(' · ', array_filter([$this->agent->browser, $this->agent->platform, $this->ip]));
    }

    protected function icon(): string
    {
        return 'o-shield-check';
    }

    protected function url(): string
    {
        return AccountPage::url();
    }
}

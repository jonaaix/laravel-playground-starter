<?php

declare(strict_types=1);

namespace App\Navigation;

enum ModuleGroupEnum: string
{
    case Administration = 'administration';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::Administration => __('Administration'),
            self::System => __('System'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Administration => 'o-shield-check',
            self::System => 'o-server-stack',
        };
    }

    public function accent(): string
    {
        return match ($this) {
            self::Administration => '180',
            self::System => 'muted',
        };
    }
}

<?php

declare(strict_types=1);

namespace App\Pages\AppSettings;

use App\Navigation\ModuleGroupEnum;
use App\Pages\Modules\ModulesPage;
use App\Shell\Page;
use Illuminate\Http\Request;

class AppSettingsPage extends Page
{
    public static function title(): string
    {
        return __('App Settings');
    }

    public static function icon(): string
    {
        return 'o-cog-6-tooth';
    }

    public static function group(): ModuleGroupEnum
    {
        return ModuleGroupEnum::System;
    }

    public static function parent(): string
    {
        return ModulesPage::class;
    }

    public function props(Request $request): array
    {
        return app(AppSettingsProps::class)->build($request);
    }
}

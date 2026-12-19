<?php

declare(strict_types=1);

namespace App\Pages\Users;

use App\Navigation\ModuleGroupEnum;
use App\Pages\Modules\ModulesPage;
use App\Shell\Page;
use Illuminate\Http\Request;

class UsersPage extends Page
{
    public static function title(): string
    {
        return __('Users');
    }

    public static function icon(): string
    {
        return 'o-users';
    }

    public static function group(): ModuleGroupEnum
    {
        return ModuleGroupEnum::Administration;
    }

    public static function parent(): string
    {
        return ModulesPage::class;
    }

    public function props(Request $request): array
    {
        return app(UsersProps::class)->build($request);
    }
}

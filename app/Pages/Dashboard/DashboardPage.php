<?php

declare(strict_types=1);

namespace App\Pages\Dashboard;

use App\Shell\Page;
use Illuminate\Http\Request;

class DashboardPage extends Page
{
    public static function title(): string
    {
        return __('Dashboard');
    }

    public static function icon(): string
    {
        return 'o-home';
    }

    public static function slug(): string
    {
        return '';
    }

    public static function navigationSort(): ?int
    {
        return 1;
    }

    public function props(Request $request): array
    {
        return app(DashboardProps::class)->build($request);
    }
}

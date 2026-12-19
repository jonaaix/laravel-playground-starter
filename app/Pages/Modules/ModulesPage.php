<?php

declare(strict_types=1);

namespace App\Pages\Modules;

use App\Shell\Page;
use Illuminate\Http\Request;

class ModulesPage extends Page
{
    public static function title(): string
    {
        return __('Modules');
    }

    public static function icon(): string
    {
        return 'o-squares-2x2';
    }

    public static function navigationSort(): ?int
    {
        return 2;
    }

    public function props(Request $request): array
    {
        return app(ModulesProps::class)->build($request);
    }
}

<?php

declare(strict_types=1);

namespace App\Data;

use App\Navigation\ModuleGroupEnum;
use Spatie\LaravelData\Data;

class ModuleLinkData extends Data
{
    public function __construct(
        public string $label,
        public string $routeName,
        public string $icon,
        public ModuleGroupEnum $group,
        public string $ability,
    ) {}
}

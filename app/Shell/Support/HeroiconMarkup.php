<?php

declare(strict_types=1);

namespace App\Shell\Support;

use BladeUI\Icons\Exceptions\SvgNotFound;

class HeroiconMarkup
{
    public static function svg(?string $icon): string
    {
        if (blank($icon)) {
            return '';
        }

        try {
            return svg('heroicon-'.$icon)->toHtml();
        } catch (SvgNotFound) {
            return '';
        }
    }
}

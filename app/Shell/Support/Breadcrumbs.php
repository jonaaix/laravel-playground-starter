<?php

declare(strict_types=1);

namespace App\Shell\Support;

use App\Shell\Page;

class Breadcrumbs
{
    /**
     * @param  class-string<Page>  $page
     * @return list<array{label: string, url: string}>
     */
    public static function for(string $page): array
    {
        $trail = [];

        for ($current = $page; $current !== null; $current = $current::parent()) {
            array_unshift($trail, ['label' => $current::title(), 'url' => $current::url()]);
        }

        return count($trail) > 1 ? $trail : [];
    }
}

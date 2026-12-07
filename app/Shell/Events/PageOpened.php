<?php

declare(strict_types=1);

namespace App\Shell\Events;

use App\Shell\Page;
use Illuminate\Contracts\Auth\Authenticatable;

final readonly class PageOpened
{
    /**
     * @param  class-string<Page>  $page
     */
    public function __construct(
        public string $page,
        public Authenticatable $user,
    ) {}
}

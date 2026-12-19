<?php

declare(strict_types=1);

namespace App\Shell;

final readonly class Panel
{
    /**
     * @param  list<class-string>  $searchSources
     */
    public function __construct(
        public string $id,
        public string $path,
        public string $label,
        public string $ability,
        public string $primary,
        public string $accountRoute,
        public string $logoutRoute,
        public array $searchSources,
    ) {}

    public function routeName(string $name): string
    {
        return $this->id.'.'.$name;
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    public function route(string $name, array $parameters = []): string
    {
        return route($this->routeName($name), $parameters);
    }
}

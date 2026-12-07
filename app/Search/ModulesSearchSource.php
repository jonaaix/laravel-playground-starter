<?php

declare(strict_types=1);

namespace App\Search;

use Aaix\LaravelIslandsSearch\Contracts\SearchSource;
use Aaix\LaravelIslandsSearch\SearchHit;
use App\Pages\Modules\Queries\ModulesCatalogQuery;
use App\Shell\PanelRegistry;
use Illuminate\Contracts\Auth\Authenticatable;

class ModulesSearchSource implements SearchSource
{
    public function __construct(
        private readonly ModulesCatalogQuery $catalog,
        private readonly PanelRegistry $panels,
    ) {}

    public function key(): string
    {
        return 'modules';
    }

    public function label(): string
    {
        return __('Modules');
    }

    public function isVisibleTo(Authenticatable $user): bool
    {
        return true;
    }

    public function search(string $query, int $limit): array
    {
        $needle = mb_strtolower(trim($query));

        return collect($this->catalog->entries($this->panels->current(request())))
            ->filter(fn (array $entry): bool => str_contains(mb_strtolower($entry['label']), $needle)
                || str_contains(mb_strtolower($entry['group']->label()), $needle))
            ->take($limit)
            ->map(fn (array $entry): SearchHit => new SearchHit(
                title: $entry['label'],
                url: $entry['url'],
                subtitle: $entry['group']->label(),
                icon: $entry['icon'],
            ))
            ->values()
            ->all();
    }
}

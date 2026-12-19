<?php

declare(strict_types=1);

namespace App\Pages\Modules\Queries;

use App\Data\ModuleLinkData;
use App\Navigation\ModuleGroupEnum;
use App\Navigation\ModuleLinks;
use App\Shell\PageRegistry;
use App\Shell\Panel;
use App\Shell\Support\HeroiconMarkup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ModulesCatalogQuery
{
    public function __construct(
        private readonly ModuleLinks $links,
        private readonly PageRegistry $pages,
    ) {}

    /**
     * @return list<array{key: string, label: string, icon: string, accent: string, entries: list<array{label: string, url: string, icon: string}>}>
     */
    public function groups(Panel $panel): array
    {
        $entries = $this->entries($panel);

        return collect(ModuleGroupEnum::cases())
            ->map(fn (ModuleGroupEnum $group): array => [
                'key' => $group->value,
                'label' => $group->label(),
                'icon' => HeroiconMarkup::svg($group->icon()),
                'accent' => $group->accent(),
                'entries' => collect($entries)
                    ->filter(fn (array $entry): bool => $entry['group'] === $group)
                    ->map(fn (array $entry): array => [
                        'label' => $entry['label'],
                        'url' => $entry['url'],
                        'icon' => HeroiconMarkup::svg($entry['icon']),
                    ])
                    ->values()
                    ->all(),
            ])
            ->filter(fn (array $group): bool => $group['entries'] !== [])
            ->values()
            ->all();
    }

    /**
     * @return list<array{ref: string, group: ModuleGroupEnum, label: string, url: string, icon: ?string}>
     */
    public function entries(Panel $panel): array
    {
        return collect([...$this->pageEntries($panel), ...$this->linkEntries()])
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();
    }

    /**
     * @return list<array{ref: string, group: ModuleGroupEnum, label: string, url: string, icon: ?string}>
     */
    private function pageEntries(Panel $panel): array
    {
        return collect($this->pages->accessibleIn($panel, Auth::user()))
            ->filter(fn (string $page): bool => $page::group() instanceof ModuleGroupEnum)
            ->map(fn (string $page): array => [
                'ref' => $page::routeName(),
                'group' => $page::group(),
                'label' => $page::title(),
                'url' => $page::url(),
                'icon' => $page::icon(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{ref: string, group: ModuleGroupEnum, label: string, url: string, icon: ?string}>
     */
    private function linkEntries(): array
    {
        return collect($this->links->all())
            ->filter(fn (ModuleLinkData $link): bool => Gate::allows($link->ability))
            ->map(fn (ModuleLinkData $link): array => [
                'ref' => $link->routeName,
                'group' => $link->group,
                'label' => $link->label,
                'url' => route('module-links.open', ['moduleRef' => $link->routeName]),
                'icon' => $link->icon,
            ])
            ->values()
            ->all();
    }
}

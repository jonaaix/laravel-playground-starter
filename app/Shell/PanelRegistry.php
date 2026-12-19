<?php

declare(strict_types=1);

namespace App\Shell;

use Illuminate\Http\Request;
use InvalidArgumentException;

class PanelRegistry
{
    public const string REQUEST_ATTRIBUTE = 'shell.panel';

    /** @var array<string, Panel>|null */
    private ?array $panels = null;

    /**
     * @return array<string, Panel>
     */
    public function all(): array
    {
        return $this->panels ??= collect((array) config('shell.panels', []))
            ->map(fn (array $panel, string $id): Panel => new Panel(
                id: $id,
                path: trim((string) $panel['path'], '/'),
                label: (string) ($panel['label'] ?? $id),
                ability: (string) $panel['ability'],
                primary: (string) ($panel['primary'] ?? ''),
                accountRoute: (string) $panel['account_route'],
                logoutRoute: (string) $panel['logout_route'],
                searchSources: array_values((array) ($panel['search_sources'] ?? [])),
            ))
            ->all();
    }

    public function get(string $id): Panel
    {
        return $this->all()[$id] ?? throw new InvalidArgumentException("Unknown panel [{$id}].");
    }

    public function default(): Panel
    {
        return $this->get((string) config('shell.default_panel'));
    }

    public function current(Request $request): Panel
    {
        $panel = $request->attributes->get(self::REQUEST_ATTRIBUTE);

        return $panel instanceof Panel ? $panel : $this->default();
    }
}

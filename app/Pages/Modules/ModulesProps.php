<?php

declare(strict_types=1);

namespace App\Pages\Modules;

use App\Pages\Modules\Queries\ModulesCatalogQuery;
use App\Shell\PanelRegistry;
use Illuminate\Http\Request;

class ModulesProps
{
    public function __construct(
        private readonly ModulesCatalogQuery $query,
        private readonly PanelRegistry $panels,
    ) {}

    /**
     * @return array{groups: list<array<string, mixed>>, initial: array{q: string}}
     */
    public function build(Request $request): array
    {
        return [
            'groups' => $this->query->groups($this->panels->current($request)),
            'initial' => [
                'q' => trim($request->string('q')->toString()),
            ],
        ];
    }
}

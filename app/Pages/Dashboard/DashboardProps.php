<?php

declare(strict_types=1);

namespace App\Pages\Dashboard;

use App\Pages\Modules\ModulesPage;
use App\Shell\PanelRegistry;
use App\Pages\Dashboard\Queries\QuickAccessQuery;
use Illuminate\Http\Request;

class DashboardProps
{
    public function __construct(
        private readonly QuickAccessQuery $quickAccess,
        private readonly PanelRegistry $panels,
    ) {}

    /**
     * @return array{userName: string, quickAccess: list<array{label: string, group: string, url: string, icon: string}>, modulesUrl: string}
     */
    public function build(Request $request): array
    {
        $user = $request->user();

        return [
            'userName' => (string) $user?->name,
            'quickAccess' => $user === null ? [] : $this->quickAccess->entries($user, $this->panels->current($request)),
            'modulesUrl' => ModulesPage::url(),
        ];
    }
}

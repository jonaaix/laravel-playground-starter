<?php

declare(strict_types=1);

namespace App\Navigation;

use App\Data\ModuleLinkData;

class ModuleLinks
{
    /**
     * @return list<ModuleLinkData>
     */
    public function all(): array
    {
        return [
            new ModuleLinkData(
                label: __('Log Viewer'),
                routeName: 'log-viewer.index',
                icon: 'o-document-text',
                group: ModuleGroupEnum::System,
                ability: 'viewLogViewer',
            ),
        ];
    }
}

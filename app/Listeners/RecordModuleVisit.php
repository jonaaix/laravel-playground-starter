<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Navigation\ModuleGroupEnum;
use App\Services\ModuleVisitRecorder;
use App\Shell\Events\PageOpened;

class RecordModuleVisit
{
    public function __construct(private readonly ModuleVisitRecorder $recorder) {}

    public function handle(PageOpened $event): void
    {
        if ($event->user instanceof User && $event->page::group() instanceof ModuleGroupEnum) {
            $this->recorder->record($event->user, $event->page::routeName());
        }
    }
}

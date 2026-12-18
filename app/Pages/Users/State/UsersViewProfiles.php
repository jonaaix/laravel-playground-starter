<?php

declare(strict_types=1);

namespace App\Pages\Users\State;

use App\Enums\DatagridSectionEnum;
use App\Pages\Users\Queries\UsersQuery;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileSchema;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileStore;

class UsersViewProfiles
{
    public static function store(): ViewProfileStore
    {
        return new ViewProfileStore(DatagridSectionEnum::Users, self::schema());
    }

    private static function schema(): ViewProfileSchema
    {
        return ViewProfileSchema::make()
            ->text('q')
            ->choice('status', UsersQuery::STATUSES)
            ->choice('sort', UsersQuery::SORTABLE)
            ->choice('dir', ['asc', 'desc'])
            ->choice('perPage', UsersQuery::PER_PAGE_OPTIONS)
            ->keyList('cols', UsersPreferences::COLUMNS);
    }
}

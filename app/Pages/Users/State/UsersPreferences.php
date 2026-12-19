<?php

declare(strict_types=1);

namespace App\Pages\Users\State;

use App\Enums\DatagridSectionEnum;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceSchema;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceStore;

class UsersPreferences
{
    public const array COLUMNS = ['name', 'email', 'status', 'last_login_at', 'created_at', 'actions'];

    public static function store(): PreferenceStore
    {
        return new PreferenceStore(DatagridSectionEnum::Users, PreferenceSchema::make()->columns(self::COLUMNS)->choice('mode', ['table', 'cards'], 'table'));
    }
}

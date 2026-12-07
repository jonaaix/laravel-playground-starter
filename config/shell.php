<?php

declare(strict_types=1);

use App\Search\ModulesSearchSource;

return [

    'default_panel' => 'admin',

    'panels' => [
        'admin' => [
            'path' => 'admin',
            'label' => 'Admin',
            'ability' => 'accessAdminPanel',
            'primary' => 'blue',
            'account_route' => 'admin.account',
            'logout_route' => 'logout',
            'search_sources' => [
                ModulesSearchSource::class,
            ],
        ],
    ],

    'pages' => [
        'app/Pages',
        'app/Modules/*/Pages',
    ],

    'error_component' => 'Pages/Errors/Error',

    'appearances' => ['system', 'light', 'dark'],

];

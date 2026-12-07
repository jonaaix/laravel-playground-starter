<?php

declare(strict_types=1);

return [

    'ssr' => [
        'enabled' => false,
    ],

    'pages' => [
        'ensure_pages_exist' => false,
        'paths' => [
            app_path(),
        ],
        'extensions' => [
            'page.vue',
        ],
    ],

    'testing' => [
        'ensure_pages_exist' => true,
    ],

];

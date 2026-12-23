<?php

return [
    'route_prefix' => env('TAILADMIN_ROUTE_PREFIX', 'admin'),

    'route_name_prefix' => env('TAILADMIN_ROUTE_NAME_PREFIX', 'tailadmin.'),

    'middleware' => ['web'],

    'assets' => [
        'resources/css/tailadmin/admin.css',
        'resources/js/tailadmin/admin.js',
    ],
];

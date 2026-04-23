<?php

return [
    'modules' => [
        'settings' => ['index', 'create'],
        'dashboard' => ['index'],
        'roles' => ['index', 'create', 'edit', 'delete'],

    ],

    'roles' => [
        'super-admin' => ['*'],
        'admin' => [
            'dashboard.index',
            'roles.index',
            'roles.create',

        ],
        'user' => [],

    ],

    'registration_role_map' => [
        'user' => 'user',
    ],
];

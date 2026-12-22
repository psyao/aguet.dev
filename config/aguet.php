<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Filament admin user
    |--------------------------------------------------------------------------
    | Seeded by AdminUserSeeder. Never commit real credentials — these come
    | from the environment.
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Source repository
    |--------------------------------------------------------------------------
    | Trusted constant (never DB content) used to build the footer commit/repo
    | links. Override per-environment with AGUET_REPO_URL if the repo moves.
    */
    'repo_url' => env('AGUET_REPO_URL', 'https://github.com/psyao/aguet.dev'),

];

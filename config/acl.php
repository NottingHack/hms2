<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    */
    'roles' => [
        'entity' => Hms\Entities\Role::class,
    ],
    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    |
    | Available drivers: config|doctrine
    | When set to config, add the permission names to list
    |
    | The doctrine driver reads the permissions table while booting, so set
    | ACL_PERMISSIONS_DRIVER=config to run artisan before that table exists
    |
    */
    'permissions' => [
        'driver' => env('ACL_PERMISSIONS_DRIVER', 'doctrine'),
        'entity' => LaravelDoctrine\ACL\Permissions\Permission::class,
        'list' => [],
    ],
    /*
    |--------------------------------------------------------------------------
    | Organisations
    |--------------------------------------------------------------------------
    */
    'organisations' => [
        'entity' => App\Organisation::class,
    ],
];

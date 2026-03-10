<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Protected Roles
    |--------------------------------------------------------------------------
    |
    | Core system roles are protected from renaming/deletion to avoid
    | accidental lockouts or permission model corruption in production.
    |
    */
    'protected_roles' => [
        'superAdmin',
        'admin',
        'professor',
        'teachingStaff',
        'staff',
        'student',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sensitive Roles
    |--------------------------------------------------------------------------
    |
    | Non-superAdmin users cannot grant/revoke these roles from any account.
    |
    */
    'sensitive_roles' => [
        'superAdmin',
        'admin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Non-SuperAdmin Assignable Roles
    |--------------------------------------------------------------------------
    |
    | Users without the superAdmin role can only assign these role names.
    | This prevents privilege escalation through custom high-privilege roles.
    |
    */
    'non_super_admin_assignable_roles' => [
        'professor',
        'teachingStaff',
        'staff',
        'student',
    ],
];

<?php

/*
|--------------------------------------------------------------------------
| Roles and permissions (DRAFT until task D6 freezes the matrix)
|--------------------------------------------------------------------------
|
| One place to change who can do what. RolesAndPermissionsSeeder reads this
| file and syncs it to the database, so after editing run:
|
|     php artisan db:seed --class=RolesAndPermissionsSeeder
|
| Permission names are "module.action". The frontend hides menu items and
| buttons by these same names.
|
*/

return [

    'permissions' => [
        // Employee file
        'employees.view', 'employees.create', 'employees.update', 'employees.delete',
        'documents.view', 'documents.manage',

        // Organisation
        'departments.view', 'departments.manage',
        'positions.view', 'positions.manage',

        // Attendance and leaves
        'attendance.view', 'attendance.manage',
        'leaves.view', 'leaves.create', 'leaves.approve',
        'leave_types.manage',

        // Job grades and allowance, evaluations
        'grades.view', 'grades.manage',
        'evaluations.view', 'evaluations.manage',

        // Reports and AI
        'reports.view', 'reports.export',
        'ai.view',

        // Main settings (الاعدادات الرئيسية)
        'settings.manage',

        // Administration: only the Head of HR
        'users.manage',
        'roles.manage',
    ],

    'roles' => [
        // Head of HR: full access, plus adding and removing administrators and privileges.
        'head_of_hr' => ['*'],

        // HR Administrator: full access, except managing administrators and privileges.
        'hr_admin' => ['*', '!users.manage', '!roles.manage'],

        // HR Employee: day-to-day office work.
        'hr_employee' => [
            'employees.view',
            'documents.view',
            'departments.view',
            'positions.view',
            'attendance.view',
            'leaves.view', 'leaves.create',
            'reports.view',
        ],
    ],

];

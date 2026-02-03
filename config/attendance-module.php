<?php

return [
    'statuses' => ['present', 'absent', 'late', 'excused'],

    'lock_after_days' => 3,

    'default_status' => 'present',

    'allow_edit' => true,

    'periods' => ['morning', 'afternoon'],

    'default_period' => 'morning',

    'models' => [
        'class'   => '',
        'subject' => '',
        'session' => '',
        'term'    => '',
        'user'    => '',
    ],

    'default_export_path' => storage_path('app/attendance-exports'),

];


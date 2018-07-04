<?php
return [
    'areas' => [
        'admin' => ['prefix' => 'admin'],
        'user' => ['prefix' => '']
    ],
    'login' => [
        'maxAttempts' => 3
    ],
    'email_validation' => false,
    'thumbnails' => [
        'profile' => [
            'SMALL_IMAGE' => [
                'width' => 100,
                'height' => 100
            ],
            'MEDIUM_IMAGE' => [
                'width' => 400,
                'height' => 400
            ]
        ]
    ],
    'threshold_for_notifying_not_logged_in_users' => 10
];
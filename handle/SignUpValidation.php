<?php

$validation = [

    'username' => [
        'filter_type' => FILTER_VALIDATE_REGEXP,
        'options' => [
            'options' => [
                'regexp' => "/^[a-zA-Z0-9]{3,10}$/"
            ]
        ],
        'error' => "Name must be 3–10 characters and contain only letters and numbers"
    ],

    'email' => [
        'filter_type' => FILTER_VALIDATE_EMAIL,
        'options' => [],
        'error' => "Email is not valid"
    ],

    'password' => [
        'filter_type' => FILTER_VALIDATE_REGEXP,
        'options' => [
            'options' => [
                'regexp' => "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/"
            ]
        ],
        'error' => "Password must be at least 8 characters with at least one letter and one number"
    ],

    'phone' => [
        'filter_type' => FILTER_VALIDATE_REGEXP,
        'options' => [
            'options' => [
                'regexp' => "/^\d{11}$/"
            ]
        ],
        'error' => "Phone must be exactly 11 digits"
    ],
];
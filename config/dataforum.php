<?php

return [
    'initial_admin' => [
        'name' => env('DATAFORUM_ADMIN_NAME', 'Administrateur Data Forum'),
        'email' => env('DATAFORUM_ADMIN_EMAIL'),
        'password' => env('DATAFORUM_ADMIN_PASSWORD'),
    ],

    // Affichés aux inscrits en attente de validation (laisser vide pour masquer).
    'review_delay_days' => env('DATAFORUM_REVIEW_DELAY_DAYS'),
    'contact_email' => env('DATAFORUM_CONTACT_EMAIL'),

    // Interpréteurs utilisés par « php artisan dataforum:verifier-fiches ».
    'interpreters' => [
        'python' => env('DATAFORUM_PYTHON', 'python3'),
        'r' => env('DATAFORUM_RSCRIPT', 'Rscript'),
    ],
];

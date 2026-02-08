<?php

return [
    'default_provider' => env('NFE_PROVIDER', 'acbr'),

    'acbr' => [
        'base_url' => env('ACBR_BASE_URL', 'http://localhost:3434'),
        'issue_endpoint' => env('ACBR_ISSUE_ENDPOINT', '/nfe/issue'),
        'token' => env('ACBR_TOKEN'),
        'payload_wrapper' => env('ACBR_PAYLOAD_WRAPPER'),
        'headers' => [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
    ],
];

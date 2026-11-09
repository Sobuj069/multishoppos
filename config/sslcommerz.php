<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSLCommerz Store Credentials & Gateway Configuration
    |--------------------------------------------------------------------------
    | Default sandbox credentials allow immediate testing:
    | Store ID: testbox
    | Store Password: qwerty
    | Mode: 'sandbox' (testing) or 'live' (production)
    */
    'store_id' => env('SSLCZ_STORE_ID', 'testbox'),
    'store_password' => env('SSLCZ_STORE_PASSWORD', 'qwerty'),
    'mode' => env('SSLCZ_MODE', 'sandbox'), // 'sandbox' or 'live'
    'currency' => env('SSLCZ_CURRENCY', 'BDT'),

    /*
    |--------------------------------------------------------------------------
    | SSLCommerz API V4 Endpoints
    |--------------------------------------------------------------------------
    */
    'endpoints' => [
        'sandbox' => [
            'make_payment' => 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php',
            'order_validate' => 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php',
            'transaction_status' => 'https://sandbox.sslcommerz.com/validator/api/merchantTransIDvalidationAPI.php',
        ],
        'live' => [
            'make_payment' => 'https://securepay.sslcommerz.com/gwprocess/v4/api.php',
            'order_validate' => 'https://securepay.sslcommerz.com/validator/api/validationserverAPI.php',
            'transaction_status' => 'https://securepay.sslcommerz.com/validator/api/merchantTransIDvalidationAPI.php',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SSL Verification Settings (set false on local/Laragon dev if cURL ca-bundle issue)
    |--------------------------------------------------------------------------
    */
    'verify_ssl' => env('SSLCZ_VERIFY_SSL', false),
];

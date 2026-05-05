<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'sifalopay' => [
        'username' => env('SIFALOPAY_USERNAME'),
        'password' => env('SIFALOPAY_PASSWORD'),
        'gateway_url' => env('SIFALOPAY_GATEWAY_URL', 'https://api.sifalopay.com/gateway/'),
        'verify_url' => env('SIFALOPAY_VERIFY_URL', 'https://api.sifalopay.com/gateway/verify.php'),
        'checkout_url' => env('SIFALOPAY_CHECKOUT_URL', 'https://pay.sifalo.com/checkout/'),
    ],

];

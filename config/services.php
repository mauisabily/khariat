<?php

return [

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

    'affanpay' => [
        'email' => env('AFFANPAY_EMAIL'),
        'password' => env('AFFANPAY_PASSWORD'),
        'redirect_url' => env('AFFANPAY_REDIRECT_URL', '/user/pembayaran'),
        'callback_url' => env('AFFANPAY_CALLBACK_URL', '/api/payment/affanpay/callback'),
    ],

];

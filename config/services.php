<?php

return [
    'support' => [
        'email' => env('SUPPORT_EMAIL', 'support@stwis.com'),
    ],
    'whatsapp' => [
        'order_number' => env('WHATSAPP_ORDER_NUMBER'),
    ],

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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'payment_gateways' => [
        'opay_enabled' => env('PAYMENT_GATEWAY_OPAY_ENABLED', true),
        'opay_create_url' => env('OPAY_CREATE_URL', env('CREATE_CASHIER_URL', 'https://testapi.opaycheckout.com/api/v1/international/cashier/create')),
        'opay_status_url' => env('OPAY_STATUS_URL', 'https://testapi.opaycheckout.com/api/v1/international/cashier/status'),
        'opay_public_key' => env('OPAY_PUBLIC_KEY'),
        'opay_secret_key' => env('OPAY_SECRET_KEY', env('OPAY_SECRETE_KEY')),
        'opay_merchant_id' => env('OPAY_MERCHANT_ID'),
        'nine_psb_enabled' => env('PAYMENT_GATEWAY_9PSB_ENABLED', false),
        'nine_psb_base_url' => env('NINE_PSB_BASE_URL'),
        'nine_psb_public_key' => env('NINE_PSB_PUBLIC_KEY'),
        'nine_psb_private_key' => env('NINE_PSB_PRIVATE_KEY'),
        'nine_psb_business_code' => env('NINE_PSB_BUSINESS_CODE'),
        'nine_psb_amount_unit' => env('NINE_PSB_AMOUNT_UNIT', 'naira'),
        'nine_psb_expiry_minutes' => env('NINE_PSB_EXPIRY_MINUTES', 30),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI')
    ],
    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URI'),
    ],

];

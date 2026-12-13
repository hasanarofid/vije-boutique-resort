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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', 'http://127.0.0.1:8000/auth/google/callback'),
    ],

    'alaric' => [
        'booking_url' => env('ALARIC_BOOKING_URL', 'https://booking.vijeboutiqueresort.com/rates/index'),
        'modify_url' => env('ALARIC_MODIFY_URL', 'https://booking.vijeboutiqueresort.com/rates/index'),
        'property_id' => env('ALARIC_PROPERTY_ID', 'VBRH'),
        'calendar_url' => env('ALARIC_CALENDAR_URL', 'https://webapi-au.alaric.id/vbr/x/calendar/VBRH'),
        'calendar_user' => env('ALARIC_CALENDAR_USER'),
        'calendar_pass' => env('ALARIC_CALENDAR_PASS'),
    ],

    'gtm' => [
        'container_id' => env('GTM_CONTAINER_ID'),
    ],

    'finance_api' => [
        'enabled' => env('FINANCE_API_ENABLED', false),
        'base_url' => env('FINANCE_API_BASE_URL'),
        'auth_type' => env('FINANCE_API_AUTH_TYPE', 'bearer'),
        'token' => env('FINANCE_API_TOKEN'),
        'webhook_secret' => env('FINANCE_WEBHOOK_SECRET'),
    ],

];

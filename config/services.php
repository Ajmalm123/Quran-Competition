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

    'otp' => [
        /*
        |--------------------------------------------------------------------------
        | Default OTP (until SMS gateway is integrated)
        |--------------------------------------------------------------------------
        | Works across all environments (including production).
        | To disable once SMS gateway is integrated, set DEFAULT_OTP= in .env.
        */
        'default_code' => env('DEFAULT_OTP', '123456'),
    ],

    'thibyan' => [
        'public_enabled' => filter_var(env('THIBYAN_PUBLIC_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'preview_secret' => env('THIBYAN_PREVIEW_SECRET', 'thibyan-preview-2026'),
    ],

];

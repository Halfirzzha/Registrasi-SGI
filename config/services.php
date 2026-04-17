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

    'sms_reset' => [
        'enabled' => env('SMS_RESET_ENABLED', false),
        'provider' => env('SMS_RESET_PROVIDER'),
        'from' => env('SMS_RESET_FROM'),
    ],

    'turnstile' => [
        'enabled' => filter_var(env('TURNSTILE_ENABLED', false), FILTER_VALIDATE_BOOL),
        'test_mode' => filter_var(env('TURNSTILE_TEST_MODE', false), FILTER_VALIDATE_BOOL),
        'test_token' => env('TURNSTILE_TEST_TOKEN', 'k6-turnstile-valid-token'),
        'site_key' => env('TURNSTILE_SITE_KEY', ''),
        'secret_key' => env('TURNSTILE_SECRET_KEY', ''),
        'verify_url' => env('TURNSTILE_VERIFY_URL', 'https://challenges.cloudflare.com/turnstile/v0/siteverify'),
    ],

    // PT Strategis Global Industri internal notifications
    // Using config() (not env() directly) ensures compatibility with php artisan config:cache.
    'sgi' => [
        'vendor_notification_email' => env('VENDOR_NOTIFICATION_EMAIL', ''),
        'vendor_side_effects_enabled' => filter_var(env('VENDOR_SIDE_EFFECTS_ENABLED', true), FILTER_VALIDATE_BOOL),
        'vendor_side_effects_queue' => env('VENDOR_SIDE_EFFECTS_QUEUE', 'notifications'),
        'vendor_side_effects_chunk_size' => (int) env('VENDOR_SIDE_EFFECTS_CHUNK_SIZE', 500),
        'vendor_database_notification_enabled' => filter_var(env('VENDOR_DATABASE_NOTIFICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
        'vendor_database_notification_active_only' => filter_var(env('VENDOR_DATABASE_NOTIFICATION_ACTIVE_ONLY', true), FILTER_VALIDATE_BOOL),
        'backoffice_rate_limit_per_minute' => (int) env('BACKOFFICE_RATE_LIMIT_PER_MINUTE', 180),
        'public_vendor_rate_limit_per_minute' => (int) env('PUBLIC_VENDOR_RATE_LIMIT_PER_MINUTE', 45),
        'health_rate_limit_per_minute' => (int) env('HEALTH_RATE_LIMIT_PER_MINUTE', 30),
        'health_expose_details' => filter_var(env('HEALTH_EXPOSE_DETAILS', false), FILTER_VALIDATE_BOOL),
        'public_registration_status_cache_seconds' => max(0, (int) env('PUBLIC_REGISTRATION_STATUS_CACHE_SECONDS', 20)),
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file stores configuration for third-party services used by
    | BusinessBots. The actual secret values should stay in your .env
    | file / Coolify Environment Variables.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Postmark
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Amazon SES
    |--------------------------------------------------------------------------
    */

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Slack
    |--------------------------------------------------------------------------
    */

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Meta - Instagram
    |--------------------------------------------------------------------------
    |
    | Used by the Instagram channel OAuth flow.
    |
    */

    'meta' => [
        'app_id' => env('META_APP_ID'),

        'app_secret' => env('META_APP_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | PyRunner
    |--------------------------------------------------------------------------
    |
    | BusinessBots uses PyRunner to execute Python automation scripts.
    |
    */

    'pyrunner' => [
        'worker_token' => env(
            'PYRUNNER_WORKER_TOKEN'
        ),

        'api_token' => env(
            'PYRUNNER_API_TOKEN'
        ),

        // Starts the client-advice script straight away after a request is
        // submitted. Optional: the script's 5-minute schedule is the backup.
        'advice_webhook' => env(
            'PYRUNNER_ADVICE_WEBHOOK_URL'
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | LinkedIn
    |--------------------------------------------------------------------------
    */

    'linkedin' => [
        'client_id' => env(
            'LINKEDIN_CLIENT_ID'
        ),

        'client_secret' => env(
            'LINKEDIN_CLIENT_SECRET'
        ),

        'redirect_uri' => env(
            'LINKEDIN_REDIRECT_URI'
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google
    |--------------------------------------------------------------------------
    */

    'google' => [
        'client_id' => env(
            'GOOGLE_CLIENT_ID'
        ),

        'client_secret' => env(
            'GOOGLE_CLIENT_SECRET'
        ),

        'redirect_uri' => env(
            'GOOGLE_REDIRECT_URI'
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | AIOS CRM
    |--------------------------------------------------------------------------
    */

    'crm' => [
        'webhook_url' => env('CRM_WEBHOOK_URL') ?: env('AIOS_WEBHOOK_URL'),

        'webhook_secret' => env('CRM_WEBHOOK_SECRET'),

        'timeout_seconds' => (int) env('CRM_WEBHOOK_TIMEOUT_SECONDS', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Analytics (GA4 + Google Search Console)
    |--------------------------------------------------------------------------
    */

    'analytics' => [
        'ga4_measurement_id' => env('GA4_MEASUREMENT_ID'),
        'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    ],

    // Cloudflare Turnstile for public forms (global_test.md #4). Empty = off.
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

];

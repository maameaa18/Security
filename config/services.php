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

    'semgrep' => [
        // Command used to start Semgrep (a full path if it is not on PATH).
        'binary' => env('SEMGREP_BINARY', 'semgrep'),
        // Folder holding SecureScope's own rule files.
        'rules' => env('SEMGREP_RULES', base_path('semgrep/rules')),
        // Seconds before a scan of one file is stopped.
        'timeout' => (int) env('SEMGREP_TIMEOUT', 30),
        // Private folder where code is written while it is being scanned.
        'work_dir' => env('SEMGREP_WORK_DIR', storage_path('app/private/analyzer')),
    ],

];

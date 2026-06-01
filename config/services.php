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

    'judge0' => [
        'base_url' => env('JUDGE0_BASE_URL', 'http://localhost:2358'),
        'api_key' => env('JUDGE0_API_KEY'),
        'rapidapi_host' => env('JUDGE0_RAPIDAPI_HOST', 'judge0-ce.p.rapidapi.com'),
        'timeout' => env('JUDGE0_TIMEOUT', 20),
        'languages' => [
            'javascript' => 63,
            'python' => 71,
            'php' => 68,
            'cpp' => 54,
        ],
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY') ?: env('OPEN_AI_TOKEN') ?: env('open_ai_token'),
        'model' => env('OPENAI_MODEL', 'gpt-5.5'),
        'timeout' => env('OPENAI_TIMEOUT', 60),
    ],

];

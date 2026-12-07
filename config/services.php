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

    'hh_rss' => [
        'enabled' => (bool) env('HH_RSS_ENABLED', true),
        'url' => env('HH_RSS_URL', 'https://hh.kz/search/vacancy/rss'),
        'user_agent' => env('HH_USER_AGENT', 'JobFinderDemo/1.0 (support@jobfinder.kz)'),
        'limit' => (int) env('HH_RSS_IMPORT_LIMIT', 200),
        'queries' => array_values(array_filter(array_map('trim', explode('|', env(
            'HH_RSS_QUERIES',
            'area=40|area=160|area=159|area=40&text=стажировка|area=40&text=intern|area=40&text=junior|area=40&text=Python|area=40&text=Data|area=40&text=Frontend|area=40&text=Backend',
        ))))),
    ],

    'assistant' => [
        'base_url' => env('ASSISTANT_BASE_URL', 'https://api.deepseek.com/v1'),
        'api_key' => env('ASSISTANT_API_KEY'),
        'model' => env('ASSISTANT_MODEL', 'deepseek-chat'),
        'timeout' => (int) env('ASSISTANT_TIMEOUT', 20),
        'max_tokens' => (int) env('ASSISTANT_MAX_TOKENS', 600),
        'temperature' => (float) env('ASSISTANT_TEMPERATURE', 0.4),
        'json_mode' => (bool) env('ASSISTANT_JSON_MODE', true),
        'disable_thinking' => (bool) env('ASSISTANT_DISABLE_THINKING', false),
    ],

];

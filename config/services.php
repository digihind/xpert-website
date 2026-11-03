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

    /*
    |--------------------------------------------------------------------------
    | Xpert AWB Tracking API
    |--------------------------------------------------------------------------
    |
    | Token is issued by the Key Account Manager. Without it the public
    | tracking page silently falls back to locally stored consignments.
    |
    */

    'xpert_tracking' => [
        'endpoint' => env('XPERT_TRACK_ENDPOINT', 'http://api.xpertlogistics.co/api/Tracking/TrackingDetail'),
        'token' => env('XPERT_TRACK_TOKEN'),
        'timeout' => (int) env('XPERT_TRACK_TIMEOUT', 15),
        'cache_ttl' => (int) env('XPERT_TRACK_CACHE_TTL', 90),
        'verify' => env('XPERT_TRACK_VERIFY_SSL', true),
    ],

];

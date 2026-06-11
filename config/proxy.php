<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Proxy Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the proxy configuration for HTTP requests.
    | You can enable/disable proxy usage and configure proxy servers.
    |
    */

    'enabled' => env('PROXY_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | HTTP Proxy Settings
    |--------------------------------------------------------------------------
    |
    | Configure HTTP proxy server details. If enabled, all HTTP requests
    | will be routed through the specified proxy server.
    |
    */

    'http' => [
        'host' => env('HTTP_PROXY_HOST'),
        'port' => env('HTTP_PROXY_PORT'),
        'username' => env('HTTP_PROXY_USERNAME'),
        'password' => env('HTTP_PROXY_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTPS Proxy Settings
    |--------------------------------------------------------------------------
    |
    | Configure HTTPS proxy server details. If enabled, all HTTPS requests
    | will be routed through the specified proxy server.
    |
    */

    'https' => [
        'host' => env('HTTPS_PROXY_HOST'),
        'port' => env('HTTPS_PROXY_PORT'),
        'username' => env('HTTPS_PROXY_USERNAME'),
        'password' => env('HTTPS_PROXY_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | No Proxy List
    |--------------------------------------------------------------------------
    |
    | List of domains that should bypass proxy settings.
    | Use wildcards (*) for subdomain matching.
    |
    */

    'no_proxy' => array_filter(explode(',', env('NO_PROXY', 'localhost,127.0.0.1,::1'))),

    /*
    |--------------------------------------------------------------------------
    | SSL Verification
    |--------------------------------------------------------------------------
    |
    | Whether to verify SSL certificates for HTTPS requests.
    | Set to false for development or when dealing with self-signed certificates.
    |
    */

    'ssl_verify' => env('SSL_VERIFY', true),

    /*
    |--------------------------------------------------------------------------
    | Default HTTP Options
    |--------------------------------------------------------------------------
    |
    | Default options for HTTP client requests.
    |
    */

    'default_options' => [
        'timeout' => env('HTTP_TIMEOUT', 30),
        'connect_timeout' => env('HTTP_CONNECT_TIMEOUT', 10),
        'max_redirects' => env('HTTP_MAX_REDIRECTS', 5),
        'allow_redirects' => [
            'max' => env('HTTP_MAX_REDIRECTS', 5),
            'track_redirects' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Agent
    |--------------------------------------------------------------------------
    |
    | Default user agent string for HTTP requests.
    |
    */

    'user_agent' => env('HTTP_USER_AGENT', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'),
];
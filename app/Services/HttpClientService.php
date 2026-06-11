<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;

class HttpClientService
{
    /**
     * Create HTTP client with proxy configuration
     */
    public static function create(array $options = []): PendingRequest
    {
        $proxyConfig = config('proxy');
        $httpOptions = array_merge($proxyConfig['default_options'], $options);

        // Create HTTP client instance
        $client = Http::withOptions([
            'verify' => $proxyConfig['ssl_verify'],
            'timeout' => $httpOptions['timeout'],
            'connect_timeout' => $httpOptions['connect_timeout'],
            'allow_redirects' => $httpOptions['allow_redirects'],
        ]);

        // Set user agent
        $client->withUserAgent($proxyConfig['user_agent']);

        // Configure proxy if enabled
        if ($proxyConfig['enabled']) {
            $client = self::configureProxy($client, $proxyConfig);
        }

        return $client;
    }

    /**
     * Configure proxy settings for HTTP client
     */
    private static function configureProxy(PendingRequest $client, array $proxyConfig): PendingRequest
    {
        $httpProxy = $proxyConfig['http'];
        $httpsProxy = $proxyConfig['https'];

        // Build proxy configuration
        $proxySettings = [];

        // HTTP Proxy
        if ($httpProxy['host']) {
            $proxy = $httpProxy['host'] . ':' . ($httpProxy['port'] ?? 8080);
            if ($httpProxy['username'] && $httpProxy['password']) {
                $proxy = $httpProxy['username'] . ':' . $httpProxy['password'] . '@' . $proxy;
            }
            $proxySettings['http'] = 'http://' . $proxy;
        }

        // HTTPS Proxy
        if ($httpsProxy['host']) {
            $proxy = $httpsProxy['host'] . ':' . ($httpsProxy['port'] ?? 8080);
            if ($httpsProxy['username'] && $httpsProxy['password']) {
                $proxy = $httpsProxy['username'] . ':' . $httpsProxy['password'] . '@' . $proxy;
            }
            $proxySettings['https'] = 'http://' . $proxy;
        }

        // No proxy list
        if (!empty($proxyConfig['no_proxy'])) {
            $proxySettings['no'] = $proxyConfig['no_proxy'];
        }

        if (!empty($proxySettings)) {
            $client->withOptions(['proxy' => $proxySettings]);
        }

        return $client;
    }

    /**
     * Create HTTP client specifically for API requests.
     * Uses a simple User-Agent to avoid CloudFlare bot detection issues.
     */
    public static function createForApi(string $apiKey, array $options = []): PendingRequest
    {
        return self::create($options)
            ->withUserAgent('Mozilla/5.0')
            ->withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ]);
    }

    /**
     * Create HTTP client for proxy streaming
     */
    public static function createForProxy(array $headers = [], array $options = []): PendingRequest
    {
        $defaultHeaders = [
            'Accept' => '*/*',
        ];

        return self::create($options)
            ->withHeaders(array_merge($defaultHeaders, $headers));
    }

    /**
     * Check if URL should bypass proxy
     */
    public static function shouldBypassProxy(string $url): bool
    {
        $proxyConfig = config('proxy');

        if (!$proxyConfig['enabled']) {
            return true;
        }

        $noProxyList = $proxyConfig['no_proxy'] ?? [];
        $host = parse_url($url, PHP_URL_HOST);

        foreach ($noProxyList as $noProxyHost) {
            $noProxyHost = trim($noProxyHost);
            if (empty($noProxyHost)) continue;

            // Exact match
            if ($host === $noProxyHost) {
                return true;
            }

            // Wildcard match
            if (str_contains($noProxyHost, '*')) {
                $pattern = str_replace('*', '.*', preg_quote($noProxyHost, '/'));
                if (preg_match("/^{$pattern}$/", $host)) {
                    return true;
                }
            }
        }

        return false;
    }
}

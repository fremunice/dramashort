<?php

namespace App\Services;

use App\Services\HttpClientService;
use Illuminate\Support\Facades\Log;
use Exception;

class ApiService
{
    /**
     * Make a request to the API (auto-routes to V1 or V2 based on config key).
     * Pass 'v2' as $version to use V2 API, anything else uses V1.
     */
    public static function request(string $endpoint, array $params = [], string $method = 'GET', string $version = 'v1')
    {
        $prefix = $version === 'v2' ? 'v2_api' : 'v1_api';
        $baseUrl = config("app.{$prefix}.base_url");
        $apiKey = config("app.{$prefix}.key");

        try {
            $response = HttpClientService::createForApi($apiKey);

            if ($method === 'POST') {
                $response = $response->post($baseUrl . $endpoint, $params);
            } else {
                $response = $response->get($baseUrl . $endpoint, $params);
            }

            if ($response->successful()) {
                return $response->json();
            }

            Log::error(strtoupper($prefix) . ' API request failed', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error(strtoupper($prefix) . ' API request exception', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    // Convenience shorthands
    public static function v1Request(string $endpoint, array $params = [], string $method = 'GET')
    {
        return self::request($endpoint, $params, $method, 'v1');
    }

    public static function v2Request(string $endpoint, array $params = [], string $method = 'GET')
    {
        return self::request($endpoint, $params, $method, 'v2');
    }

    /**
     * Fetch and decode JSON safely
     */
    public static function safeJson($response)
    {
        if (empty($response)) {
            return null;
        }

        try {
            if (is_string($response)) {
                return json_decode($response, true);
            }
            return $response;
        } catch (Exception $e) {
            Log::error('JSON decode failed', [
                'error' => $e->getMessage(),
                'response' => substr($response, 0, 1000)
            ]);
            return null;
        }
    }
}

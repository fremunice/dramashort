<?php

namespace App\Traits;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

trait PlatformApiTrait
{
    /**
     * Handle trending endpoint
     */
    protected function handleTrending(Request $request, string $platform, string $version = 'v1')
    {
        try {
            $data = $version === 'v2'
                ? ApiService::v2Request("/{$platform}/trending", $request->all())
                : ApiService::v1Request("/{$platform}/trending", $request->all());

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error("{$platform} trending error: " . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Handle detail endpoint
     */
    protected function handleDetail(Request $request, string $platform, string $version = 'v1', array $idParams = ['id'])
    {
        $id = null;
        foreach ($idParams as $param) {
            $id = $request->get($param);
            if ($id) break;
        }

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
            $data = $version === 'v2'
                ? ApiService::v2Request("/{$platform}/detail", ['id' => $id])
                : ApiService::v1Request("/{$platform}/detail", ['id' => $id]);

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error("{$platform} detail error: " . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Handle episode endpoint
     */
    protected function handleEpisode(Request $request, string $platform, string $version = 'v1', array $idParams = ['id'])
    {
        $id = null;
        foreach ($idParams as $param) {
            $id = $request->get($param);
            if ($id) break;
        }
        $ep = $request->get('ep', '1');

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
            // Try V2 allepisode first for unlocked episodes (only on v2 platforms)
            if ($version === 'v2') {
                $alldata = ApiService::v2Request("/{$platform}/allepisode", ['id' => $id]);
                if ($alldata && isset($alldata['episodes'])) {
                    $episode = collect($alldata['episodes'])->firstWhere('number', (int)$ep);
                    if ($episode) {
                        $episode = $this->rewriteEpisodeUrls($episode, $version);
                        return response()->json($episode);
                    }
                }
            }

            // Fallback
            $data = $version === 'v2'
                ? ApiService::v2Request("/{$platform}/episode", ['id' => $id, 'ep' => $ep])
                : ApiService::v1Request("/{$platform}/episode", ['id' => $id, 'ep' => $ep]);

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            // Normalize URLs in fallback response too, if it has the same structure
            if (isset($data['hlsUrl']) || isset($data['videoUrl'])) {
                $data = $this->rewriteEpisodeUrls($data, $version);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error("{$platform} episode error: " . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Handle search endpoint
     */
    protected function handleSearch(Request $request, string $platform, string $version = 'v1')
    {
        $query = $request->get('query') ?? $request->get('q');

        if (!$query) {
            return response()->json(['error' => 'Missing query parameter'], 400);
        }

        try {
            $data = $version === 'v2'
                ? ApiService::v2Request("/{$platform}/search", ['query' => $query])
                : ApiService::v1Request("/{$platform}/search", ['query' => $query]);

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error("{$platform} search error: " . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Handle generic endpoint (recommended, foryou, etc.)
     */
    protected function handleGenericEndpoint(Request $request, string $platform, string $endpoint, string $version = 'v1')
    {
        try {
            $data = $version === 'v2'
                ? ApiService::v2Request("/{$platform}/{$endpoint}", $request->all())
                : ApiService::v1Request("/{$platform}/{$endpoint}", $request->all());

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error("{$platform} {$endpoint} error: " . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Rewrite relative API URLs in episode data to absolute URLs using the configured base URL.
     * This ensures videoUrl, hlsUrl, qualityList URLs point to the upstream API, not localhost.
     */
    private function rewriteEpisodeUrls(array $episode, string $version): array
    {
        $prefix = $version === 'v2' ? 'v2_api' : 'v1_api';
        $baseUrl = config("app.{$prefix}.base_url");

        if (!$baseUrl) {
            return $episode;
        }

        // Remove trailing /api to get the root, then append the relative path
        $base = rtrim($baseUrl, '/api');

        // Helper to rewrite a single URL
        $rewrite = function (?string $url) use ($base): ?string {
            if ($url && str_starts_with($url, '/')) {
                return $base . $url;
            }
            return $url;
        };

        // Rewrite hlsUrl
        if (isset($episode['hlsUrl'])) {
            $episode['hlsUrl'] = $rewrite($episode['hlsUrl']);
        }

        // Rewrite videoUrl
        if (isset($episode['videoUrl'])) {
            $episode['videoUrl'] = $rewrite($episode['videoUrl']);
        }

        // Rewrite url (used by some platforms)
        if (isset($episode['url'])) {
            $episode['url'] = $rewrite($episode['url']);
        }

        // Rewrite qualityList[].url
        if (isset($episode['qualityList']) && is_array($episode['qualityList'])) {
            foreach ($episode['qualityList'] as $i => $q) {
                if (isset($q['url'])) {
                    $episode['qualityList'][$i]['url'] = $rewrite($q['url']);
                }
            }
        }

        // Rewrite data.videoUrl / data.url / data.hlsUrl (nested format)
        if (isset($episode['data'])) {
            foreach (['videoUrl', 'url', 'hlsUrl'] as $key) {
                if (isset($episode['data'][$key])) {
                    $episode['data'][$key] = $rewrite($episode['data'][$key]);
                }
            }
        }

        return $episode;
    }
}

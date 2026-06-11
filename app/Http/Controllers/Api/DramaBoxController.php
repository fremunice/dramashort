<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DramaBoxController extends Controller
{
    private const PROVIDER = 'dramabox';
    private const UPSTREAM_API = '/dramabox';

    /**
     * Get trending dramas
     */
    public function trending(Request $request)
    {
        try {
            $params = $request->all();

            // Set default language to Indonesian if not provided
            if (!isset($params['lang'])) {
                $params['lang'] = 'id';
            }

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/trending',
                $params
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            // Filter data to get items array if available
            $filteredData = is_array($data) ? $data : ($data['items'] ?? []);

            return response()->json($filteredData);
        } catch (\Exception $e) {
            Log::error('DramaBox trending error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get drama detail
     */
    public function detail(Request $request)
    {
        $id = $request->get('id') ?? $request->get('bookId');

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/detail',
                ['id' => $id]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            // Also fetch episodes from allepisode endpoint
            $episodesData = ApiService::v2Request(
                self::UPSTREAM_API . '/allepisode',
                ['id' => $id]
            );

            if ($episodesData && isset($episodesData['episodes'])) {
                $data['episodes'] = $episodesData['episodes'];
                $data['totalEpisodes'] = $episodesData['chapterCount'] ?? count($episodesData['episodes']);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox detail error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get episode data
     */
    public function episode(Request $request)
    {
        $id = $request->get('id') ?? $request->get('bookId');
        $ep = $request->get('ep', '1');

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
            // Try V2 API first (premium, all episodes unlocked)
            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/allepisode',
                ['id' => $id]
            );

            if ($data && isset($data['episodes'])) {
                $episode = collect($data['episodes'])->firstWhere('number', (int)$ep);
                if ($episode) {
                    // Convert relative hlsUrl to absolute URL with V2 base
                    if (isset($episode['hlsUrl']) && str_starts_with($episode['hlsUrl'], '/')) {
                        $base = rtrim(config('app.v2_api.base_url'), '/api');
                        $episode['hlsUrl'] = $base . $episode['hlsUrl'];
                    }
                    return response()->json($episode);
                }
            }

            // Fallback to V2 API
            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/episode',
                [
                    'id' => $id,
                    'ep' => $ep
                ]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox episode error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Search dramas
     */
    public function search(Request $request)
    {
        $query = $request->get('query') ?? $request->get('q');

        if (!$query) {
            return response()->json(['error' => 'Missing query parameter'], 400);
        }

        try {
            $page = $request->get('page', '1');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/search',
                [
                    'query' => $query,
                    'page' => $page
                ]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox search error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get recommended dramas
     */
    public function recommended(Request $request)
    {
        try {
            $page = $request->get('page', '1');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/recommended',
                ['page' => $page]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox recommended error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get hot rank dramas
     */
    public function hotrank(Request $request)
    {
        try {
            $page = $request->get('page', '1');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/hotrank',
                ['page' => $page]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox hotrank error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get for you dramas
     */
    public function foryou(Request $request)
    {
        try {
            $page = $request->get('page', '1');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/foryou',
                ['page' => $page]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox foryou error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get all episodes
     */
    public function allepisode(Request $request)
    {
        $id = $request->get('id') ?? $request->get('bookId');

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/allepisode',
                ['id' => $id]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox allepisode error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get available languages
     */
    public function languages(Request $request)
    {
        try {
            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/languages',
                []
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('DramaBox languages error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

}

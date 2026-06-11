<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PineDramaController extends Controller
{
    private const PROVIDER = 'pinedrama';
    private const UPSTREAM_API = '/pinedrama';

    /**
     * Get trending dramas
     */
    public function trending(Request $request)
    {
        try {
            $lang = $request->get('lang', 'id');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/trending',
                ['lang' => $lang]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('PineDrama trending error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get drama detail
     */
    public function detail(Request $request)
    {
        $id = $request->get('id') ?? $request->get('collectionId');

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

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('PineDrama detail error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get all episodes
     */
    public function allepisode(Request $request)
    {
        $id = $request->get('id') ?? $request->get('collectionId');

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
            Log::error('PineDrama allepisode error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get episode data
     */
    public function episode(Request $request)
    {
        $id = $request->get('id');
        $ep = $request->get('ep', '1');

        if (!$id) {
            return response()->json(['error' => 'Missing id parameter'], 400);
        }

        try {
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
            Log::error('PineDrama episode error: ' . $e->getMessage());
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
            Log::error('PineDrama search error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Get categories
     */
    public function category(Request $request)
    {
        try {
            $category = $request->get('category');
            $page = $request->get('page', '1');

            $data = ApiService::v2Request(
                self::UPSTREAM_API . '/category',
                [
                    'category' => $category,
                    'page' => $page
                ]
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('PineDrama category error: ' . $e->getMessage());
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
            Log::error('PineDrama languages error: ' . $e->getMessage());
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
            Log::error('PineDrama foryou error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
}

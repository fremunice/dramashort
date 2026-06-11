<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\PlatformApiTrait;
use App\Services\ApiService;
use Illuminate\Http\Request;

class FlickReelsController extends Controller
{
    use PlatformApiTrait;

    private const PLATFORM = 'flickreels';
    private const VERSION = 'v1';

    public function trending(Request $request)
    {
        return $this->handleTrending($request, self::PLATFORM, self::VERSION);
    }

    public function detail(Request $request)
    {
        return $this->handleDetail($request, self::PLATFORM, self::VERSION);
    }

    public function episode(Request $request)
    {
        return $this->handleEpisode($request, self::PLATFORM, self::VERSION);
    }

    public function search(Request $request)
    {
        return $this->handleSearch($request, self::PLATFORM, self::VERSION);
    }

    public function hls(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hls', self::VERSION);
    }

    public function latest(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'latest', self::VERSION);
    }

    public function foryou(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'foryou', self::VERSION);
    }

    public function hotrank(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hotrank', self::VERSION);
    }

    public function languages(Request $request)
    {
        try {
            $data = ApiService::v2Request(
                '/' . self::PLATFORM . '/languages',
                []
            );

            if ($data === null) {
                return response()->json(['error' => 'Failed to fetch data'], 500);
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error(self::PLATFORM . ' languages error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\PlatformApiTrait;
use Illuminate\Http\Request;

class FreeReelsController extends Controller
{
    use PlatformApiTrait;

    private const PLATFORM = 'freereels';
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

    public function anime(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'anime', self::VERSION);
    }

    public function home(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'home', self::VERSION);
    }

    public function hotrank(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hotrank', self::VERSION);
    }

    public function foryou(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'foryou', self::VERSION);
    }

    public function homepage(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'homepage', self::VERSION);
    }
}

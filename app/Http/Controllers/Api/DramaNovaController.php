<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\PlatformApiTrait;
use Illuminate\Http\Request;

class DramaNovaController extends Controller
{
    use PlatformApiTrait;

    private const PLATFORM = 'dramanova';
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

    public function new(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'new', self::VERSION);
    }

    public function romance(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'romance', self::VERSION);
    }

    public function drama18(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'drama18', self::VERSION);
    }

    public function hot(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hot', self::VERSION);
    }

    public function hotplus(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hot+', self::VERSION);
    }

    public function foryou(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'foryou', self::VERSION);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\PlatformApiTrait;
use Illuminate\Http\Request;

class NetShortController extends Controller
{
    use PlatformApiTrait;

    private const PLATFORM = 'netshort';
    private const VERSION = 'v2';

    public function trending(Request $request)
    {
        return $this->handleTrending($request, self::PLATFORM, self::VERSION);
    }

    public function detail(Request $request)
    {
        return $this->handleDetail($request, self::PLATFORM, self::VERSION, ['id', 'shortPlayId']);
    }

    public function episode(Request $request)
    {
        return $this->handleEpisode($request, self::PLATFORM, self::VERSION, ['id', 'shortPlayId']);
    }

    public function search(Request $request)
    {
        return $this->handleSearch($request, self::PLATFORM, self::VERSION);
    }

    public function recommended(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'recommended', self::VERSION);
    }

    public function hotrank(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'hotrank', self::VERSION);
    }

    public function foryou(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'foryou', self::VERSION);
    }

    public function theaters(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'theaters', self::VERSION);
    }

    public function languages(Request $request)
    {
        return $this->handleGenericEndpoint($request, self::PLATFORM, 'languages', self::VERSION);
    }

}

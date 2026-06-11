<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class AnichinService
{
    protected string $defaultSource = 'dramabox';

    // V1 API (for: Dramabite, DramaNova, DramaWave, ReelShort, StarShort, IDrama, GoodShort, FreeReels)
    protected string $v1BaseUrl = 'https://api.anichin.bio';
    protected string $v1ApiKey;

    // V2 API (for: DramaBox, Melolo, PineDrama, ShortMax, NetShort)
    protected string $v2BaseUrl = 'https://priv-api.anichin.bio/api';
    protected string $v2ApiKey;

    // Sources that use V1 API
    protected array $v1Sources = [
        'dramabite', 'dramanova', 'dramawave', 'reelshort',
        'starshort', 'idrama', 'goodshort', 'freereels', 'flickreels',
    ];

    public function __construct()
    {
        $this->v1ApiKey = env('ANICHIN_API_KEY', config('services.anichin.api_key'));
        $this->v2ApiKey = env('PRIV_ANICHIN_API_KEY', config('services.anichin.v2_api_key', $this->v1ApiKey));
    }

    protected function getBaseUrl(string $source): string
    {
        return in_array($source, $this->v1Sources) ? $this->v1BaseUrl : $this->v2BaseUrl;
    }

    protected function getApiKey(string $source): string
    {
        return in_array($source, $this->v1Sources) ? $this->v1ApiKey : $this->v2ApiKey;
    }

    public function setSource(string $source): self
    {
        $this->defaultSource = $source;
        return $this;
    }

    public function trending(?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'trending');
    }

    public function forYou(?string $source = null, int $page = 1): array
    {
        return $this->get($source ?? $this->defaultSource, 'foryou', ['page' => $page]);
    }

    public function search(string $query, ?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'search', ['query' => $query]);
    }

    public function detail(string $id, ?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'detail', ['id' => $id]);
    }

    public function episode(string $id, string $ep, ?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'episode', ['id' => $id, 'ep' => $ep]);
    }

    public function recommended(?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'recommended');
    }

    public function hotRank(?string $source = null): array
    {
        return $this->get($source ?? $this->defaultSource, 'hotrank');
    }

    public function latest(?string $source = null, int $page = 1): array
    {
        return $this->get($source ?? $this->defaultSource, 'latest', ['page' => $page]);
    }

    public function sources(): array
    {
        return [
            'dramabox'   => ['name' => 'DramaBox',   'id' => '42000007806'],
            'reelshort'  => ['name' => 'ReelShort',  'id' => '699d1eefa3a7262cff05534b'],
            'shortmax'   => ['name' => 'ShortMax',   'id' => '18854'],
            'netshort'   => ['name' => 'NetShort',   'id' => '2034157133506805762'],
            'goodshort'  => ['name' => 'GoodShort',  'id' => '31001188126'],
            'dramawave'  => ['name' => 'DramaWave',  'id' => 'LeMYdgoXZM'],
            'flickreels' => ['name' => 'FlickReels', 'id' => '5672'],
            'freereels'  => ['name' => 'FreeReels',  'id' => '51bAUXzvfP'],
            'stardusttv' => ['name' => 'StardustTV', 'id' => '146'],
            'idrama'     => ['name' => 'iDrama',     'id' => '160000641712'],
            'dramanova'  => ['name' => 'DramaNova',  'id' => '102062'],
            'starshort'  => ['name' => 'StarShort',  'id' => 'j0NM'],
            'dramabite'  => ['name' => 'DramaBite',  'id' => '15384'],
            'melolo'     => ['name' => 'Melolo',     'id' => '7522723499182394385'],
            'moboreels'  => ['name' => 'MoboReels',  'id' => '41896322'],
            'flareflow'  => ['name' => 'FlareFlow',  'id' => '746751'],
        ];
    }

    protected function get(string $source, string $path, array $params = []): array
    {
        $baseUrl = $this->getBaseUrl($source);
        $apiKey = $this->getApiKey($source);
        $url = "{$baseUrl}/{$source}/{$path}";

        $response = Http::timeout(30)
            ->withHeaders([
                'X-API-Key' => $apiKey,
                'User-Agent' => 'Mozilla/5.0',
                'Accept' => 'application/json',
            ])
            ->get($url, $params);

        if ($response->failed()) {
            return [
                'error' => true,
                'message' => "API error: {$response->status()}",
                'status' => $response->status(),
            ];
        }

        $body = $response->json();

        if (isset($body['error'])) {
            return [
                'error' => true,
                'message' => $body['message'] ?? $body['error'],
                'status' => $body['status'] ?? 500,
            ];
        }

        return $body['items'] ?? $body['data'] ?? $body['rows'] ?? $body;
    }
}

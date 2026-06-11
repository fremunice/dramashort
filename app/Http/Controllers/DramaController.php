<?php

namespace App\Http\Controllers;

use App\Services\AnichinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DramaController extends Controller
{
    protected AnichinService $api;

    public function __construct(AnichinService $api)
    {
        $this->api = $api;
    }

    public function home(Request $request)
    {
        $source = $request->get('source', 'dramabox');
        $sources = $this->api->sources();

        $trending = $this->filterValid($this->api->trending($source));
        $forYou = $this->filterValid($this->api->forYou($source));
        $recommended = $this->filterValid($this->api->recommended($source));

        return view('home', compact('trending', 'forYou', 'recommended', 'source', 'sources'));
    }

    protected function filterValid(array $items): array
    {
        if (isset($items['error'])) {
            return $items;
        }

        return array_values(array_filter($items, function ($item) {
            return ($item['id'] ?? $item['dramaId'] ?? $item['drama_id'] ?? $item['_id'] ?? null) !== null;
        }));
    }

    public function trending(Request $request)
    {
        $source = $request->get('source', 'dramabox');
        $sources = $this->api->sources();
        $data = $this->filterValid($this->api->trending($source));

        return view('browse', compact('data', 'source', 'sources'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $source = $request->get('source', 'dramabox');
        $sources = $this->api->sources();

        $results = [];
        if ($query) {
            $results = $this->filterValid($this->api->search($query, $source));
        }

        return view('search', compact('results', 'query', 'source', 'sources'));
    }

    public function detail(Request $request, string $id)
    {
        $source = $request->get('source', 'dramabox');
        $sources = $this->api->sources();

        $drama = $this->api->detail($id, $source);

        if (isset($drama['error'])) {
            abort(404, 'Drama not found');
        }

        return view('detail', compact('drama', 'id', 'source', 'sources'));
    }

    public function watch(Request $request, string $id, string $ep = '1')
    {
        $source = $request->get('source', 'dramabox');
        $sources = $this->api->sources();

        $drama = $this->api->detail($id, $source);
        $data = $this->api->episode($id, $ep, $source);

        if (isset($drama['error'])) {
            abort(404, 'Drama not found');
        }

        if (isset($data['error'])) {
            Log::warning('Episode API error', [
                'episode_id' => $id,
                'ep' => $ep,
                'provider' => $source,
                'http_status' => $data['status'] ?? null,
                'message' => $data['message'] ?? 'Unknown error',
            ]);
            abort(404, 'Episode not found');
        }

        $videoUrl = $data['videoUrl'] ?? $data['video'] ?? $data['url'] ?? null;
        if (empty($videoUrl) || ($data['locked'] ?? false)) {
            Log::info('Episode video unavailable', [
                'episode_id' => $id,
                'ep' => $ep,
                'provider' => $source,
                'locked' => $data['locked'] ?? false,
                'has_video' => !empty($videoUrl),
            ]);
        }

        return view('watch', compact('drama', 'data', 'id', 'ep', 'source', 'sources'));
    }

    public function sourceJson()
    {
        return response()->json($this->api->sources());
    }

    /**
     * Advanced video proxy with HLS manifest rewriting.
     * Based on DramaShort Next.js implementation.
     */
    public function proxy(Request $request)
    {
        // Handle CORS preflight
        if ($request->isMethod('options')) {
            return response('', 200, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
                'Access-Control-Allow-Headers' => '*',
            ]);
        }

        $url = $request->get('url');
        $referer = $request->get('referer');

        if (!$url || !str_starts_with($url, 'http')) {
            return response('Missing or invalid URL parameter', 400);
        }

        try {
            // Prepare headers
            $headers = [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Accept' => '*/*',
                'Referer' => $referer ?: parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/',
            ];

            // Add Range header if requested (for seeking)
            if ($request->hasHeader('Range')) {
                $headers['Range'] = $request->header('Range');
            }

            // Fetch with redirect following
            $response = Http::withoutVerifying()
                ->timeout(60)
                ->withHeaders($headers)
                ->get($url);

            if ($response->failed()) {
                Log::error('Proxy fetch failed', ['url' => $url, 'status' => $response->status()]);
                return response('Upstream Error: ' . $response->status(), $response->status());
            }

            $contentType = strtolower($response->header('Content-Type') ?? '');
            $lowUrl = strtolower($url);
            $body = $response->body();

            // Detect content type
            $isM3u8 = str_contains($contentType, 'mpegurl') ||
                      str_contains($contentType, 'm3u8') ||
                      str_contains($lowUrl, '.m3u8');

            $isVtt = str_contains($contentType, 'text/vtt') ||
                     str_ends_with($lowUrl, '.vtt') ||
                     str_ends_with($lowUrl, '.srt') ||
                     $request->get('type') === 'sub';

            // Binary streaming (MP4, TS segments) - return directly
            if (!$isM3u8 && !$isVtt && (
                str_contains($lowUrl, '.mp4') ||
                str_contains($lowUrl, '.ts') ||
                str_contains($contentType, 'video/')
            )) {
                $responseHeaders = [
                    'Content-Type' => $contentType ?: 'video/mp4',
                    'Access-Control-Allow-Origin' => '*',
                    'Accept-Ranges' => 'bytes',
                ];

                if ($response->header('Content-Length')) {
                    $responseHeaders['Content-Length'] = $response->header('Content-Length');
                }
                if ($response->header('Content-Range')) {
                    $responseHeaders['Content-Range'] = $response->header('Content-Range');
                }

                return response($body, $response->status(), $responseHeaders);
            }

            // Check if content is actually M3U8 (headers can lie)
            $firstChunk = substr($body, 0, 100);
            $isM3u8Content = str_contains($firstChunk, '#EXTM3U');

            // HLS Manifest Rewriting
            if ($isM3u8 || $isM3u8Content) {
                $baseUrl = parse_url($url);
                $basePath = preg_replace('/\/[^\/]*$/', '/', $url);

                $subUrl = $request->get('sub');
                $isMasterPlaylist = str_contains($body, '#EXT-X-STREAM-INF');

                // Rewrite all URLs in manifest to proxy through our server
                $lines = explode("\n", $body);
                $rewritten = [];

                foreach ($lines as $line) {
                    $trimmed = trim($line);

                    if (empty($trimmed)) {
                        $rewritten[] = $line;
                        continue;
                    }

                    // Rewrite URI in tags (e.g., EXT-X-KEY)
                    if (str_starts_with($trimmed, '#')) {
                        $line = preg_replace_callback('/URI="([^"]+)"/', function($matches) use ($basePath, $referer) {
                            $uri = $matches[1];

                            // Make absolute URL
                            if (!str_starts_with($uri, 'http')) {
                                $uri = $basePath . $uri;
                            }

                            // Proxy it
                            $proxyUrl = route('video.proxy', ['url' => $uri]);
                            if ($referer) {
                                $proxyUrl .= '&referer=' . urlencode($referer);
                            }

                            return 'URI="' . $proxyUrl . '"';
                        }, $line);

                        $rewritten[] = $line;
                        continue;
                    }

                    // Rewrite segment URLs (non-comment lines)
                    if (!str_starts_with($trimmed, '#')) {
                        // Make absolute URL
                        if (!str_starts_with($trimmed, 'http')) {
                            $trimmed = $basePath . $trimmed;
                        }

                        // Proxy it
                        $proxyUrl = route('video.proxy', ['url' => $trimmed]);
                        if ($referer) {
                            $proxyUrl .= '&referer=' . urlencode($referer);
                        }

                        $rewritten[] = $proxyUrl;
                        continue;
                    }

                    $rewritten[] = $line;
                }

                $rewrittenBody = implode("\n", $rewritten);

                // Inject subtitle track if provided
                if ($isMasterPlaylist && $subUrl) {
                    $proxiedSubUrl = route('video.proxy', ['url' => $subUrl, 'type' => 'sub']);
                    if ($referer) {
                        $proxiedSubUrl .= '&referer=' . urlencode($referer);
                    }

                    $mediaLine = '#EXT-X-MEDIA:TYPE=SUBTITLES,GROUP-ID="subs",NAME="Indonesia",DEFAULT=YES,AUTOSELECT=YES,LANGUAGE="id",URI="' . $proxiedSubUrl . '"';

                    $rewrittenBody = str_replace('#EXTM3U', "#EXTM3U\n" . $mediaLine, $rewrittenBody);

                    // Add SUBTITLES attribute to stream info
                    $rewrittenBody = preg_replace(
                        '/#EXT-X-STREAM-INF:(.*)(?!SUBTITLES=)/m',
                        '#EXT-X-STREAM-INF:$1,SUBTITLES="subs"',
                        $rewrittenBody
                    );
                }

                return response($rewrittenBody, 200, [
                    'Content-Type' => 'application/vnd.apple.mpegurl',
                    'Access-Control-Allow-Origin' => '*',
                    'Cache-Control' => 'no-store',
                ]);
            }

            // VTT/SRT Subtitle handling
            if ($isVtt || str_ends_with($lowUrl, '.srt') || $request->get('type') === 'sub') {
                $vttContent = $body;
                $isSrt = str_contains($lowUrl, '.srt') || $request->get('type') === 'sub';

                // Convert SRT to WebVTT
                if ($isSrt && !str_contains($firstChunk, 'WEBVTT')) {
                    $vttContent = str_replace("\r\n", "\n", $vttContent);
                    $vttContent = preg_replace('/(\d{2}:\d{2}:\d{2}),(\d{3})/', '$1.$2', $vttContent);
                    $vttContent = "WEBVTT\n\n" . $vttContent;
                }

                // Add line positioning for better subtitle display
                $vttContent = preg_replace(
                    '/((?:\d{2}:)?\d{2}:\d{2}\.\d{3} --> (?:\d{2}:)?\d{2}:\d{2}\.\d{3})(.*)/',
                    function($matches) {
                        return str_contains($matches[2], 'line:') ? $matches[0] : $matches[1] . ' line:75%' . $matches[2];
                    },
                    $vttContent
                );

                return response($vttContent, 200, [
                    'Content-Type' => 'text/vtt',
                    'Access-Control-Allow-Origin' => '*',
                    'Cache-Control' => 'no-store',
                ]);
            }

            // Fallback: return as-is
            return response($body, $response->status(), [
                'Content-Type' => $contentType,
                'Access-Control-Allow-Origin' => '*',
            ]);

        } catch (\Exception $e) {
            Log::error('Proxy error', ['url' => $url, 'error' => $e->getMessage()]);
            return response('Internal Server Error: ' . $e->getMessage(), 500);
        }
    }
}

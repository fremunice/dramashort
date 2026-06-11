<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HttpClientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProxyController extends Controller
{
    private const MAX_REDIRECTS = 5;

    /**
     * Proxy video streaming with HLS rewriting
     */
    public function video(Request $request)
    {
        $url = $request->get('url');
        $refererParam = $request->get('referer');

        if (!$url) {
            return response('Missing URL parameter', 400);
        }

        try {
            // Normalize localhost URLs for Docker (port 999 → 80)
            $url = $this->normalizeLocalhostUrl($url);

            $lowUrl = strtolower($url);
            $isKnownVideo = str_contains($lowUrl, '.mp4') || str_contains($lowUrl, '.ts') || str_contains($lowUrl, '.m4s');
            $isKnownM3u8 = str_contains($lowUrl, '.m3u8');
            $isKnownSub = str_contains($lowUrl, '.vtt') || str_contains($lowUrl, '.srt') || $request->get('type') === 'sub';

            // For known video extensions, stream directly
            if ($isKnownVideo) {
                return $this->streamBinaryNative($url, $request);
            }

            // For known m3u8/subtitle, fetch and process
            if ($isKnownM3u8 || $isKnownSub) {
                $body = $this->fetchBody($url, $refererParam, $request);
                if ($body === null) {
                    Log::warning("Proxy 502: fetchBody returned null for m3u8/sub URL: {$url}");
                    return response('Upstream Error', 502);
                }
                return $this->processTextContent($body, $url, $lowUrl, $request, $refererParam);
            }

            // For URLs without known extension, try streaming first and detect content type
            // from response headers without downloading the full body.
            $detected = $this->detectAndStream($url, $request);
            if ($detected !== null) {
                return $detected;
            }

            // Fallback: try buffered fetch
            Log::debug("Proxy fallback to buffered fetch for: {$url}");
            $body = $this->fetchBody($url, $refererParam, $request);
            if ($body === null) {
                Log::warning("Proxy 502: fetchBody returned null for URL: {$url}");
                return response('Upstream Error', 502);
            }
            return $this->processTextContent($body, $url, $lowUrl, $request, $refererParam);

        } catch (\Exception $e) {
            Log::error('Proxy error: ' . $e->getMessage());
            return response('Internal Server Error', 500);
        }
    }

    /**
     * Try to detect content type via stream headers (without downloading body)
     * and return appropriate response. Returns null if detection fails.
     */
    private function detectAndStream(string $url, Request $request): ?\Symfony\Component\HttpFoundation\Response
    {
        // Fix localhost URL for Docker: port 999 (host) → port 80 (container)
        $url = $this->normalizeLocalhostUrl($url);

        $referer = parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/';
        $headerStr = "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n";
        $headerStr .= "Referer: {$referer}\r\n";
        $headerStr .= "Accept: */*\r\n";
        if ($request->hasHeader('Range')) {
            $headerStr .= "Range: {$request->header('Range')}\r\n";
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => $headerStr,
                'timeout' => 15,
                'follow_location' => 1,
                'max_redirects' => 5,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);

        $upstream = @fopen($url, 'rb', false, $ctx);
        if (!$upstream) {
            return null;
        }

        // Read Content-Type from response headers
        $meta = @stream_get_meta_data($upstream);
        $contentType = '';
        $contentLength = null;
        if ($meta && isset($meta['wrapper_data'])) {
            foreach ($meta['wrapper_data'] as $header) {
                if (stripos($header, 'Content-Type:') === 0) {
                    $contentType = strtolower(trim(substr($header, 13)));
                } elseif (stripos($header, 'Content-Length:') === 0) {
                    $contentLength = trim(substr($header, 15));
                }
            }
        }

        // If content type is video, stream it directly
        if (str_contains($contentType, 'video/')) {
            $respHeaders = [
                'Content-Type' => $contentType,
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
                'Access-Control-Allow-Headers' => 'Range, Accept, Origin, Referer',
                'Accept-Ranges' => 'bytes',
            ];
            if ($contentLength) {
                $respHeaders['Content-Length'] = $contentLength;
            }

            $statusCode = $request->hasHeader('Range') ? 206 : 200;

            return response()->stream(function () use ($upstream) {
                if (!$upstream) return;
                while (!feof($upstream)) {
                    if (connection_aborted()) break;
                    echo fread($upstream, 65536);
                    flush();
                }
                fclose($upstream);
            }, $statusCode, $respHeaders);
        }

        // Not a video - close and let caller handle via buffered fetch
        fclose($upstream);
        return null;
    }

    /**
     * Fetch full response body from upstream with redirect handling
     */
    private function fetchBody(string $url, ?string $refererParam, Request $request): ?string
    {
        // Fix localhost URL for Docker: port 999 (host) → port 80 (container)
        $url = $this->normalizeLocalhostUrl($url);

        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept' => '*/*',
            'Referer' => $refererParam ?: parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/',
        ];

        if ($request->hasHeader('Range')) {
            $headers['Range'] = $request->header('Range');
        }

        try {
            $response = HttpClientService::createForProxy($headers, [
                'allow_redirects' => [
                    'max' => self::MAX_REDIRECTS,
                    'track_redirects' => true,
                ],
                'timeout' => 30,
            ])->get($url);

            if (!$response->successful()) {
                $bodyPreview = mb_substr($response->body(), 0, 200);
                Log::error("Proxy fetch failed for {$url}: status={$response->status()}, body={$bodyPreview}");
                return null;
            }

            return $response->body();
        } catch (\Exception $e) {
            Log::error("Proxy fetch exception for {$url}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Normalize localhost URLs for Docker environment.
     * Port 999 on the host maps to port 80 inside the container.
     */
    private function normalizeLocalhostUrl(string $url): string
    {
        $parts = parse_url($url);
        if (!$parts || !isset($parts['host'])) {
            return $url;
        }

        $host = $parts['host'];
        $port = $parts['port'] ?? 80;

        // If this is a localhost URL with port 999 (host port), rewrite to port 80 (container port)
        if (in_array($host, ['localhost', '127.0.0.1']) && $port === 999) {
            $newUrl = ($parts['scheme'] ?? 'http') . '://' . $host . ':80';
            if (isset($parts['path'])) $newUrl .= $parts['path'];
            if (isset($parts['query'])) $newUrl .= '?' . $parts['query'];
            if (isset($parts['fragment'])) $newUrl .= '#' . $parts['fragment'];
            Log::debug("Proxy normalized localhost URL: {$url} → {$newUrl}");
            return $newUrl;
        }

        return $url;
    }

    /**
     * Process text content (m3u8 or subtitle) and return appropriate response
     */
    private function processTextContent(string $body, string $url, string $lowUrl, Request $request, ?string $refererParam): \Illuminate\Http\Response
    {
        $contentType = '';
        $firstChunk = substr($body, 0, 100);
        $isM3u8Content = str_contains($firstChunk, '#EXTM3U');
        $isSubContent = str_contains($lowUrl, '.srt') || str_contains($lowUrl, '.vtt') || $request->get('type') === 'sub';

        // Determine origin for rewrites
        $host = $request->header('X-Forwarded-Host') ?? $request->header('Host');
        $proto = $request->header('X-Forwarded-Proto') ?? $request->getScheme();
        $origin = "{$proto}://{$host}";

        // Handle M3U8 playlist rewriting
        if ($isM3u8Content) {
            return $this->rewriteM3u8($body, $url, $origin, $refererParam, $request->get('sub'));
        }

        // Handle VTT/SRT subtitles
        if ($isSubContent) {
            return $this->convertToVtt($body, $lowUrl, $request->get('type'));
        }

        // Fallback: return as-is
        return response($body, 200)
            ->header('Content-Type', $contentType ?: 'application/octet-stream')
            ->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * Stream binary content (video files) - reads from upstream in chunks
     * using fopen/stream_copy_to_stream for efficient streaming without
     * loading the entire file into memory.
     */
    private function streamBinary($response, $request)
    {
        $headers = [
            'Content-Type' => $response->header('Content-Type') ?? 'video/mp4',
            'Access-Control-Allow-Origin' => '*',
            'Accept-Ranges' => 'bytes',
        ];

        if ($response->header('Content-Length')) {
            $headers['Content-Length'] = $response->header('Content-Length');
        }

        if ($response->header('Content-Range')) {
            $headers['Content-Range'] = $response->header('Content-Range');
        }

        // Use Laravel's stream() response which flushes immediately
        return response()->stream(function () use ($response) {
            try {
                $body = $response->toPsrResponse()->getBody();
                if ($body === null) return;
                while (!$body->eof()) {
                    // Check if client disconnected (frees worker early)
                    if (connection_aborted()) {
                        break;
                    }
                    $chunk = $body->read(65536);  // 64KB chunks
                    if ($chunk === '') break;
                    echo $chunk;
                    flush();
                }
            } catch (\Exception $e) {
                // Stream aborted by client - ignore, worker freed
            }
        }, $response->status(), $headers);
    }

    /**
     * Stream binary content (video files) using Guzzle with proper status/header passthrough.
     * Uses a very long timeout for large video files and streams body in chunks.
     */
    private function streamBinaryNative(string $url, Request $request)
    {
        $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
        $contentType = match ($ext) {
            'ts' => 'video/mp2t',
            'mp4' => 'video/mp4',
            'm4s' => 'video/iso.segment',
            default => 'video/mp4',
        };

        $respHeaders = [
            'Content-Type' => $contentType,
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Range, Accept, Origin, Referer',
            'Accept-Ranges' => 'bytes',
        ];

        // Build request headers for the upstream
        $referer = parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/';
        $headerStr = "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n";
        $headerStr .= "Referer: {$referer}\r\n";
        if ($request->hasHeader('Range')) {
            $headerStr .= "Range: {$request->header('Range')}\r\n";
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => $headerStr,
                'timeout' => 300,
                'follow_location' => 1,
                'max_redirects' => 5,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);

        // Open upstream stream - this also fetches the response headers
        $upstream = @fopen($url, 'rb', false, $ctx);
        if (!$upstream) {
            return response('Upstream unavailable', 502);
        }

        // Try to get Content-Length and Content-Range from the upstream response
        $meta = @stream_get_meta_data($upstream);
        if ($meta && isset($meta['wrapper_data'])) {
            foreach ($meta['wrapper_data'] as $header) {
                if (stripos($header, 'Content-Length:') === 0) {
                    $respHeaders['Content-Length'] = trim(substr($header, 15));
                } elseif (stripos($header, 'Content-Range:') === 0) {
                    $respHeaders['Content-Range'] = trim(substr($header, 14));
                }
            }
        }

        $statusCode = $request->hasHeader('Range') ? 206 : 200;

        return response()->stream(function () use ($upstream) {
            if (!$upstream) return;
            while (!feof($upstream)) {
                if (connection_aborted()) break;
                echo fread($upstream, 65536);
                flush();
            }
            fclose($upstream);
        }, $statusCode, $respHeaders);
    }

    /**
     * Rewrite M3U8 playlist URLs to proxy through our API
     */
    private function rewriteM3u8(string $content, string $originalUrl, string $origin, ?string $refererParam, ?string $subUrl)
    {
        $lines = explode("\n", $content);
        $baseUrl = $originalUrl;
        $isMasterPlaylist = str_contains($content, '#EXT-X-STREAM-INF');

        $rewritten = array_map(function ($line) use ($baseUrl, $origin, $refererParam) {
            $trimmed = trim($line);
            if (empty($trimmed)) {
                return $line;
            }

            // Helper function to create proxy URL
            $createProxyUrl = function ($targetUrl) use ($origin, $refererParam) {
                $base = $origin . '/api/proxy/video?url=' . urlencode($targetUrl);
                if ($refererParam) {
                    $base .= '&referer=' . urlencode($refererParam);
                }
                return $base;
            };

            // Handle #EXT tags with URIs
            if (str_starts_with($trimmed, '#')) {
                return preg_replace_callback('/URI="([^"]+)"/', function ($matches) use ($baseUrl, $createProxyUrl) {
                    $uri = $matches[1];
                    $absoluteUrl = $this->makeAbsoluteUrl($uri, $baseUrl);
                    return 'URI="' . $createProxyUrl($absoluteUrl) . '"';
                }, $line);
            }

            // Handle resource URLs
            if (!str_starts_with($trimmed, '#')) {
                $absoluteUrl = $this->makeAbsoluteUrl($trimmed, $baseUrl);
                return $createProxyUrl($absoluteUrl);
            }

            return $line;
        }, $lines);

        $rewritten = implode("\n", $rewritten);

        // Inject subtitle track if provided
        if ($isMasterPlaylist && $subUrl) {
            $proxiedSubUrl = $origin . '/api/proxy/video?url=' . urlencode($subUrl);
            if ($refererParam) {
                $proxiedSubUrl .= '&referer=' . urlencode($refererParam);
            }

            $mediaLine = '#EXT-X-MEDIA:TYPE=SUBTITLES,GROUP-ID="subs",NAME="Indonesia",DEFAULT=YES,AUTOSELECT=YES,LANGUAGE="id",URI="' . $proxiedSubUrl . '"';
            $rewritten = str_replace('#EXTM3U', "#EXTM3U\n" . $mediaLine, $rewritten);

            // Add SUBTITLES attribute to stream info
            $rewritten = preg_replace(
                '/#EXT-X-STREAM-INF:(.*)/',
                '#EXT-X-STREAM-INF:$1,SUBTITLES="subs"',
                $rewritten
            );
        }

        return response($rewritten, 200)
            ->header('Content-Type', 'application/vnd.apple.mpegurl')
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Convert SRT to VTT and add positioning
     */
    private function convertToVtt(string $content, string $url, ?string $type)
    {
        $isSrt = str_contains($url, '.srt') || $type === 'sub';
        $firstChunk = substr($content, 0, 100);

        if ($isSrt && !str_contains($firstChunk, 'WEBVTT')) {
            // Convert SRT to VTT format
            $content = str_replace("\r\n", "\n", $content);
            $content = preg_replace('/(\d{2}:\d{2}:\d{2}),(\d{3})/', '$1.$2', $content);
            $content = "WEBVTT\n\n" . $content;
        }

        // Add positioning if not present
        $content = preg_replace_callback(
            '/((?:\d{2}:)?\d{2}:\d{2}\.\d{3} --> (?:\d{2}:)?\d{2}:\d{2}\.\d{3})(.*)/',
            function ($matches) {
                $time = $matches[1];
                $rest = $matches[2];
                if (str_contains($rest, 'line:')) {
                    return $matches[0];
                }
                return $time . ' line:75%' . $rest;
            },
            $content
        );

        return response($content, 200)
            ->header('Content-Type', 'text/vtt')
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Make URL absolute
     */
    private function makeAbsoluteUrl(string $url, string $baseUrl): string
    {
        // If already absolute, return as-is
        if (preg_match('/^https?:\/\//', $url)) {
            return $url;
        }

        $base = parse_url($baseUrl);

        // Handle protocol-relative URLs
        if (str_starts_with($url, '//')) {
            return ($base['scheme'] ?? 'https') . ':' . $url;
        }

        // Handle absolute paths
        if (str_starts_with($url, '/')) {
            return ($base['scheme'] ?? 'https') . '://' . $base['host'] . $url;
        }

        // Handle relative paths
        $basePath = dirname($base['path'] ?? '/');
        $basePath = $basePath === '.' ? '/' : $basePath;

        return ($base['scheme'] ?? 'https') . '://' . $base['host'] . $basePath . '/' . $url;
    }

    /**
     * Warmup endpoint for proxy
     */
    public function warmup(Request $request)
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'Proxy is ready'
        ]);
    }
}

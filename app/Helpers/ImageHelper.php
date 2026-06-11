<?php

namespace App\Helpers;

class ImageHelper
{
    private const CDN_BASE = 'https://wsrv.nl';

    /**
     * Optimize cover image
     */
    public static function optimizeCover(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        return self::optimize($url, 400, 80, 'webp');
    }

    /**
     * Optimize poster image
     */
    public static function optimizePoster(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        return self::optimize($url, 600, 85, 'webp');
    }

    /**
     * Optimize thumbnail
     */
    public static function optimizeThumb(?string $url, int $width = 128, int $height = 192): ?string
    {
        if (empty($url)) {
            return null;
        }
        return self::optimize($url, $width, 75, 'webp', $height);
    }

    /**
     * Optimize background image
     */
    public static function optimizeBg(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        return self::optimize($url, 600, 40, 'webp', null, 10);
    }

    /**
     * Optimize banner image
     */
    public static function optimizeBanner(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        return self::optimize($url, 1200, 80, 'webp');
    }

    /**
     * Base optimization function
     */
    private static function optimize(
        string $url,
        int $width,
        int $quality,
        string $format = 'webp',
        ?int $height = null,
        ?int $blur = null
    ): string {
        $params = [
            'url' => $url,
            'w' => $width,
            'q' => $quality,
            'output' => $format,
        ];

        if ($height !== null) {
            $params['h'] = $height;
        }

        if ($blur !== null) {
            $params['blur'] = $blur;
        }

        return self::CDN_BASE . '?' . http_build_query($params);
    }
}

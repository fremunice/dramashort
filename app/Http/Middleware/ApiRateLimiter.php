<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ApiRateLimiter
{
    /**
     * Maximum requests per minute per IP
     */
    private const MAX_REQUESTS = 150;
    
    /**
     * Time window in seconds
     */
    private const TIME_WINDOW = 60;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $key = 'rate_limit:' . $ip;
        
        // Get current request count
        $requests = Cache::get($key, [
            'count' => 0,
            'reset_at' => now()->addSeconds(self::TIME_WINDOW)->timestamp
        ]);
        
        // Reset counter if time window has passed
        if (now()->timestamp > $requests['reset_at']) {
            $requests = [
                'count' => 0,
                'reset_at' => now()->addSeconds(self::TIME_WINDOW)->timestamp
            ];
        }
        
        // Check if limit exceeded
        if ($requests['count'] >= self::MAX_REQUESTS) {
            return response()->json([
                'error' => 'Terlalu Cepat!',
                'message' => 'Anda telah melebihi batas permintaan. Silakan coba lagi nanti.',
                'retry_after' => $requests['reset_at'] - now()->timestamp
            ], 429);
        }
        
        // Increment counter
        $requests['count']++;
        Cache::put($key, $requests, self::TIME_WINDOW);
        
        // Add rate limit headers to response
        $response = $next($request);
        
        $response->headers->set('X-RateLimit-Limit', self::MAX_REQUESTS);
        $response->headers->set('X-RateLimit-Remaining', self::MAX_REQUESTS - $requests['count']);
        $response->headers->set('X-RateLimit-Reset', $requests['reset_at']);
        
        return $response;
    }
}

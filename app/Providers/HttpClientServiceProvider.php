<?php

namespace App\Providers;

use App\Services\HttpClientService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;

class HttpClientServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register HttpClientService as singleton
        $this->app->singleton(HttpClientService::class, function ($app) {
            return new HttpClientService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set global HTTP client defaults if proxy is enabled
        if (config('proxy.enabled')) {
            Http::macro('withProxyDefaults', function () {
                return HttpClientService::create();
            });
        }

        // Log proxy configuration status
        if ($this->app->environment('local')) {
            $proxyEnabled = config('proxy.enabled', false);
            $sslVerify = config('proxy.ssl_verify', true);
            
            logger('HTTP Client Configuration', [
                'proxy_enabled' => $proxyEnabled,
                'ssl_verify' => $sslVerify,
                'timeout' => config('proxy.default_options.timeout', 30),
            ]);
        }
    }
}
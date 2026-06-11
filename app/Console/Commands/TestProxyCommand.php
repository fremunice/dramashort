<?php

namespace App\Console\Commands;

use App\Services\HttpClientService;
use App\Services\ApiService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Exception;

#[Signature('proxy:test {--url=https://httpbin.org/ip}')]
#[Description('Test proxy configuration and HTTP client functionality')]
class TestProxyCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Testing Proxy Configuration...');
        $this->newLine();

        // Display current configuration
        $this->displayConfiguration();

        // Test basic HTTP client
        $this->testBasicHttpClient();

        // Test API service
        $this->testApiService();

        // Test proxy bypass
        $this->testProxyBypass();

        $this->newLine();
        $this->info('✅ Proxy configuration test completed!');
    }

    private function displayConfiguration()
    {
        $this->line('<fg=cyan>Current Proxy Configuration:</>');
        $this->table(
            ['Setting', 'Value'],
            [
                ['Proxy Enabled', config('proxy.enabled') ? 'Yes' : 'No'],
                ['SSL Verify', config('proxy.ssl_verify') ? 'Yes' : 'No'],
                ['HTTP Timeout', config('proxy.default_options.timeout') . 's'],
                ['Connect Timeout', config('proxy.default_options.connect_timeout') . 's'],
                ['Max Redirects', config('proxy.default_options.max_redirects')],
                ['HTTP Proxy Host', config('proxy.http.host') ?: 'Not set'],
                ['HTTPS Proxy Host', config('proxy.https.host') ?: 'Not set'],
                ['No Proxy List', implode(', ', config('proxy.no_proxy', []))],
            ]
        );
        $this->newLine();
    }

    private function testBasicHttpClient()
    {
        $this->line('<fg=cyan>Testing Basic HTTP Client:</>');
        $url = $this->option('url');

        try {
            $client = HttpClientService::create();
            $response = $client->get($url);

            if ($response->successful()) {
                $this->line("<fg=green>✅ SUCCESS:</> HTTP request to {$url}");
                $this->line("Status: {$response->status()}");
                
                $body = $response->json();
                if (isset($body['origin'])) {
                    $this->line("Origin IP: {$body['origin']}");
                }
            } else {
                $this->line("<fg=red>❌ FAILED:</> HTTP request failed");
                $this->line("Status: {$response->status()}");
                $this->line("Response: {$response->body()}");
            }
        } catch (Exception $e) {
            $this->line("<fg=red>❌ ERROR:</> {$e->getMessage()}");
        }

        $this->newLine();
    }

    private function testApiService()
    {
        $this->line('<fg=cyan>Testing API Service Configuration:</>');

        $v1BaseUrl = config('app.v1_api.base_url');
        $v2BaseUrl = config('app.v2_api.base_url');

        $this->table(
            ['API Version', 'Base URL', 'API Key Set'],
            [
                ['V1', $v1BaseUrl, config('app.v1_api.key') ? 'Yes' : 'No'],
                ['V2', $v2BaseUrl, config('app.v2_api.key') ? 'Yes' : 'No'],
            ]
        );

        // Test if API URLs are reachable (basic connectivity)
        if ($v1BaseUrl) {
            $this->testUrlReachability('V1 API', $v1BaseUrl);
        }

        if ($v2BaseUrl) {
            $this->testUrlReachability('V2 API', $v2BaseUrl);
        }

        $this->newLine();
    }

    private function testUrlReachability(string $label, string $url)
    {
        try {
            $client = HttpClientService::create(['timeout' => 5]);
            $response = $client->head($url);
            
            if ($response->status() < 500) {
                $this->line("<fg=green>✅ {$label} reachable:</> {$url} (Status: {$response->status()})");
            } else {
                $this->line("<fg=yellow>⚠️ {$label} server error:</> {$url} (Status: {$response->status()})");
            }
        } catch (Exception $e) {
            $this->line("<fg=red>❌ {$label} unreachable:</> {$url}");
            $this->line("   Error: {$e->getMessage()}");
        }
    }

    private function testProxyBypass()
    {
        $this->line('<fg=cyan>Testing Proxy Bypass Logic:</>');

        $testUrls = [
            'http://localhost',
            'https://127.0.0.1',
            'https://api.external.com',
            'https://proxy.test.com',
        ];

        foreach ($testUrls as $url) {
            $shouldBypass = HttpClientService::shouldBypassProxy($url);
            $status = $shouldBypass ? 'BYPASS' : 'USE PROXY';
            $color = $shouldBypass ? 'yellow' : 'green';
            
            $this->line("<fg={$color}>{$status}:</> {$url}");
        }

        $this->newLine();
    }
}

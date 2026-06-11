<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiEndpointTest extends TestCase
{
    /**
     * Test proxy warmup endpoint
     */
    public function test_proxy_warmup_endpoint(): void
    {
        $response = $this->getJson('/api/proxy/warmup');

        $response->assertStatus(200)
                 ->assertJson([
                     'status' => 'ok',
                     'message' => 'Proxy is ready'
                 ]);
    }

    /**
     * Test rate limiting headers are present
     */
    public function test_rate_limiting_headers(): void
    {
        $response = $this->getJson('/api/proxy/warmup');

        $response->assertHeader('X-RateLimit-Limit')
                 ->assertHeader('X-RateLimit-Remaining')
                 ->assertHeader('X-RateLimit-Reset');
    }

    /**
     * Test API endpoint returns JSON
     */
    public function test_api_returns_json(): void
    {
        $response = $this->getJson('/api/proxy/warmup');

        $response->assertHeader('Content-Type', 'application/json');
    }

    /**
     * Test missing required parameter returns 400
     */
    public function test_missing_parameter_returns_400(): void
    {
        // Video proxy requires 'url' parameter
        $response = $this->getJson('/api/proxy/video');

        $response->assertStatus(400);
    }
}

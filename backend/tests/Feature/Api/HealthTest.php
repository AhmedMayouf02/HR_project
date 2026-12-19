<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HealthTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_is_public_and_reports_each_service(): void
    {
        Http::fake(['*/health' => Http::response(['status' => 'ok'])]);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertExactJson([
                'status' => 'ok',
                'checks' => ['database' => 'ok', 'ai_service' => 'ok'],
            ]);
    }

    public function test_a_down_ai_service_does_not_fail_the_health_check(): void
    {
        Http::fake(['*/health' => Http::response(null, 500)]);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('checks.ai_service', 'down');
    }

    public function test_the_frontend_can_get_a_csrf_cookie(): void
    {
        $this->get('/sanctum/csrf-cookie')
            ->assertNoContent()
            ->assertCookie('XSRF-TOKEN');
    }

    public function test_cors_allows_the_frontend_with_credentials(): void
    {
        config(['cors.allowed_origins' => ['http://localhost:5173']]);

        $this->withHeaders([
            'Origin' => 'http://localhost:5173',
            'Access-Control-Request-Method' => 'GET',
        ])->options('/api/v1/health')
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }
}

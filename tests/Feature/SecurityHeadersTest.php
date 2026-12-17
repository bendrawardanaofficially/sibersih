<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    private string $hotFile;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withVite();
        $this->hotFile = storage_path('framework/testing-vite.hot');
        Vite::useHotFile($this->hotFile);
    }

    protected function tearDown(): void
    {
        @unlink($this->hotFile);

        parent::tearDown();
    }

    public function test_built_assets_keep_the_strict_content_security_policy(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertHeader('Content-Security-Policy', "default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
    }

    public function test_vite_dev_server_is_allowed_only_with_a_nonce_while_running_hot(): void
    {
        file_put_contents($this->hotFile, 'http://localhost:5173');

        $policy = $this->get(route('login'))->assertOk()->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[^']+' http:\/\/localhost:5173;/", $policy);
        $this->assertStringContainsString('connect-src \'self\' http://localhost:5173 ws://localhost:5173', $policy);
        $this->assertStringContainsString("frame-ancestors 'none'", $policy);
    }

    public function test_vite_dev_server_is_never_allowed_in_production(): void
    {
        file_put_contents($this->hotFile, 'http://localhost:5173');
        $this->app['env'] = 'production';

        $policy = $this->get(route('login'))->assertOk()->headers->get('Content-Security-Policy');

        $this->assertStringNotContainsString('localhost:5173', $policy);
    }
}

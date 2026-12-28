<?php

namespace Tests\Feature;

use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_shortens_url(): void
    {
        $response = $this->post('/api/urls', ['url' => 'https://example.com']);

        $response->assertStatus(201);
        $this->assertSame(7, strlen($response->json('short_code')));

        $this->assertDatabaseHas('urls', [
            'original_url' => 'https://example.com',
            'short_code' => $response->json('short_code'),
        ]);
    }

    public function test_rejects_invalid_url(): void
    {
        $response = $this->post('/api/urls', ['url' => 'banana']);

        $response->assertStatus(422);

        $this->assertDatabaseCount('urls', 0);
    }

    public function test_redirects_to_original_url(): void
    {
        Url::create([
            'original_url' => 'https://example.com',
            'short_code' => 'abc123',
        ]);

        $response = $this->get('/abc123');

        $response->assertRedirect('https://example.com');
    }

    public function test_returns_404_for_unknown_code(): void
    {
        $response = $this->get('/url_inexistente');
        $response->assertStatus(404);
    }

    public function test_limits_shorten_requests(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->post('/api/urls', ['url' => 'banana']);
        }

        $response = $this->post('/api/urls', ['url' => 'banana']);
        $response->assertStatus(429);
    }

    public function test_opens_cached_url_without_database(): void
    {
        $url = Url::create([
            'original_url' => 'https://example.com',
            'short_code' => 'abc123',
        ]);

        $this->get('/abc123');
        $url->delete();

        $response = $this->get('/abc123');

        $response->assertRedirect('https://example.com');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Url;
use App\Services\ClickCounter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class ClickCounterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Redis::connection('counters')->del('clicks', 'clicks:batch');

        Url::create([
            'original_url' => 'https://example.com',
            'short_code' => 'abc123',
        ]);
    }

    public function test_saves_each_click_only_once(): void
    {
        $this->get('/abc123');
        $this->get('/abc123');

        app(ClickCounter::class)->save();
        app(ClickCounter::class)->save();

        $this->assertDatabaseHas('urls', ['short_code' => 'abc123', 'clicks' => 2]);
    }

    public function test_saves_batch_left_by_a_dead_worker(): void
    {
        Redis::connection('counters')->hset('clicks:batch', 'abc123', 5);
        $this->get('/abc123');

        app(ClickCounter::class)->save();
        $this->assertDatabaseHas('urls', ['short_code' => 'abc123', 'clicks' => 5]);

        app(ClickCounter::class)->save();
        $this->assertDatabaseHas('urls', ['short_code' => 'abc123', 'clicks' => 6]);
    }

    public function test_only_one_worker_saves_at_a_time(): void
    {
        $this->get('/abc123');

        /** @disregard P1013 */
        Cache::store('limiter')->lock('save-clicks', 300)->get(
            fn () => app(ClickCounter::class)->save(),
        );

        $this->assertDatabaseHas('urls', ['short_code' => 'abc123', 'clicks' => 0]);
    }
}

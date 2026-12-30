<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class ClickCounter
{
    public function add(string $shortCode): void
    {
        Redis::connection('counters')->hincrby('clicks', $shortCode, 1);
    }

    public function save(): void
    {
        // Only one worker at a time. If it dies, the lock expires after 5 minutes.
        /** @disregard P1013 */
        Cache::store('limiter')->lock('save-clicks', 300)->get(function () {
            $redis = Redis::connection('counters');

            // Does nothing when a batch was left unfinished, so that one is saved first.
            if ($redis->exists('clicks')) {
                $redis->renamenx('clicks', 'clicks:batch');
            }

            $cursor = 0;

            do {
                [$cursor, $clicks] = $redis->hscan('clicks:batch', $cursor, ['COUNT' => 1000]);

                if ($clicks) {
                    $this->addToUrls($clicks);
                    $redis->hdel('clicks:batch', array_keys($clicks));
                }
            } while ($cursor != 0);
        });
    }

    private function addToUrls(array $clicks): void
    {
        DB::update('
            UPDATE urls SET clicks = urls.clicks + batch.total::bigint
            FROM jsonb_each_text(?) AS batch (short_code, total)
            WHERE urls.short_code = batch.short_code
        ', [json_encode($clicks)]);
    }
}

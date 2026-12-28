<?php

namespace App\Services;

use App\Models\Url;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UrlShortener
{
    public function __construct(
        private IdScrambler $idScrambler,
        private Base62 $base62,
    ) {}

    public function shorten(string $originalUrl): Url
    {
        $id = DB::scalar("SELECT nextval('urls_id_seq')");

        $number = $this->idScrambler->scramble($id);
        $shortCode = $this->base62->encode($number);

        return Url::create([
            'id' => $id,
            'original_url' => $originalUrl,
            'short_code' => $shortCode,
        ]);
    }

    public function findOriginalUrl(string $shortCode): string
    {
        return Cache::remember("url:{$shortCode}", now()->addDay(), function () use ($shortCode) {
            return Url::where('short_code', $shortCode)->firstOrFail()->original_url;
        });
    }
}

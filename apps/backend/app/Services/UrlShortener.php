<?php

namespace App\Services;

use App\Models\Url;
use Illuminate\Support\Facades\DB;

class UrlShortener
{
    public function __construct(private Base62 $base62) {}

    public function shorten(string $originalUrl): Url
    {
        $id = DB::scalar("SELECT nextval('urls_id_seq')");

        $shortCode = $this->base62->encode($id);

        return Url::create([
            'id' => $id,
            'original_url' => $originalUrl,
            'short_code' => $shortCode,
        ]);
    }
}

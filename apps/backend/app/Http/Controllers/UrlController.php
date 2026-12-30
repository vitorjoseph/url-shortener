<?php

namespace App\Http\Controllers;

use App\Services\ClickCounter;
use App\Services\UrlShortener;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function __construct(
        private UrlShortener $urlShortener,
        private ClickCounter $clickCounter,
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url:http,https', 'max:2048'],
        ]);

        $url = $this->urlShortener->shorten($validated['url']);

        return response()->json(['short_code' => $url->short_code], 201);
    }

    public function redirect(string $shortCode)
    {
        $originalUrl = $this->urlShortener->findOriginalUrl($shortCode);
        $this->clickCounter->add($shortCode);

        return redirect()->away($originalUrl);
    }
}

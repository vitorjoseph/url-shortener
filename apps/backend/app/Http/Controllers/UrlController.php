<?php

namespace App\Http\Controllers;

use App\Services\UrlShortener;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function __construct(private UrlShortener $urlShortener) {}

    public function store(Request $request)
    {
        $originalUrl = $request->input('url');

        $url = $this->urlShortener->shorten($originalUrl);

        return response()->json(['short_code' => $url->short_code], 201);
    }
}

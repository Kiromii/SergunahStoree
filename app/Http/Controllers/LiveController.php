<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LiveController extends Controller
{
    /**
     * Show live streaming page (placeholder embed).
     */
    public function index()
    {
        // allow an env or config value to specify a default embed URL (YouTube/Vimeo)
        $embed = config('services.live.embed_url') ?: env('LIVE_EMBED_URL');
        return view('live.index', ['embed' => $embed]);
    }
}

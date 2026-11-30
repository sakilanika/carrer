<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    /** Serve an uploaded image. URLs are immutable (new upload = new id), so cache hard. */
    public function show(Media $media): Response
    {
        return response(base64_decode($media->data), 200, [
            'Content-Type' => $media->mime,
            'Content-Length' => $media->size,
            'Cache-Control' => 'public, max-age=31536000, s-maxage=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'",
        ]);
    }
}

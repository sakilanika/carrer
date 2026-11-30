<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            // SVG is intentionally excluded: it can carry scripts.
            // 4 MB keeps uploads under serverless request limits (Vercel: 4.5 MB);
            // the admin compresses large images in the browser before uploading.
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $file = $request->file('file');
        $media = Media::fromBytes($file->get(), $file->getMimeType(), $file->getClientOriginalName());

        return response()->json(['url' => $media->url()], 201);
    }
}

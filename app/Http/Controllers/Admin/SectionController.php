<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index(): JsonResponse
    {
        $updated = Section::pluck('updated_at', 'key');

        return response()->json(collect(SiteContent::keys())->map(fn ($key) => [
            'key' => $key,
            'updated_at' => $updated[$key] ?? null,
        ]));
    }

    public function show(string $key): JsonResponse
    {
        abort_unless(in_array($key, SiteContent::keys(), true), 404);

        return response()->json([
            'key' => $key,
            'data' => SiteContent::get($key),
            'updated_at' => Section::where('key', $key)->value('updated_at'),
        ]);
    }

    public function update(Request $request, string $key): JsonResponse
    {
        abort_unless(in_array($key, SiteContent::keys(), true), 404);

        $request->validate(['data' => ['required', 'array']]);

        $data = SiteContent::sanitize($request->input('data'));
        abort_if(strlen(json_encode($data)) > 500_000, 422, 'Content is too large.');

        $section = SiteContent::put($key, $data);

        return response()->json([
            'key' => $key,
            'data' => $section->data,
            'updated_at' => $section->updated_at,
        ]);
    }

    public function reset(string $key): JsonResponse
    {
        abort_unless(in_array($key, SiteContent::keys(), true), 404);

        Section::where('key', $key)->delete();
        SiteContent::flush();

        return $this->show($key);
    }
}

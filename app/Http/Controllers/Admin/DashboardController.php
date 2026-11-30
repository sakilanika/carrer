<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Section;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $content = SiteContent::all();

        return response()->json([
            'stats' => [
                'unread' => Inquiry::whereNull('read_at')->count(),
                'inquiries' => Inquiry::count(),
                'projects' => count($content['showcase']['projects'] ?? []) + count($content['projects']['items'] ?? []),
                'testimonials' => count($content['testimonials']['items'] ?? []),
            ],
            'recent' => Inquiry::latest()->limit(5)->get(),
            'sections' => Section::pluck('updated_at', 'key'),
        ]);
    }
}

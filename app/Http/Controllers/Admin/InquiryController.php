<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Inquiry::query()->latest();

        if ($request->input('filter') === 'unread') {
            $query->whereNull('read_at');
        }

        if ($search = trim((string) $request->input('search'))) {
            // whereLike is case-insensitive on SQLite, MySQL and Postgres (ILIKE).
            $query->where(fn ($q) => $q
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('email', "%{$search}%")
                ->orWhereLike('message', "%{$search}%"));
        }

        return response()->json([
            'items' => $query->limit(200)->get(),
            'unread' => Inquiry::whereNull('read_at')->count(),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): JsonResponse
    {
        $request->validate(['read' => ['required', 'boolean']]);
        $inquiry->update(['read_at' => $request->boolean('read') ? now() : null]);

        return response()->json($inquiry);
    }

    public function destroy(Inquiry $inquiry): JsonResponse
    {
        $inquiry->delete();

        return response()->json(['ok' => true]);
    }
}

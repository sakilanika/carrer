<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\User;
use App\Notifications\NewInquiry;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Throwable;

class InquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Honeypot: real visitors never fill the hidden "website" field.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $limit = (int) (SiteContent::get('contact')['messageLimit'] ?? 2000);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'project_type' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'min:10', 'max:'.max(100, $limit)],
        ]);

        $inquiry = Inquiry::create($data + ['ip_address' => $request->ip()]);

        // Email admins after the response is sent, so a slow or broken mail
        // server never delays (or fails) the visitor's form submission.
        defer(function () use ($inquiry) {
            try {
                Notification::send(User::where('notify_inquiries', true)->get(), new NewInquiry($inquiry));
            } catch (Throwable $e) {
                report($e);
            }
        });

        return response()->json(['ok' => true], 201);
    }
}

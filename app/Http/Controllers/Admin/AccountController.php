<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Notifications\TestEmail;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update($data);

        return response()->json(['user' => $user->only('id', 'name', 'email', 'notify_inquiries')]);
    }

    public function password(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return response()->json(['ok' => true]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $request->validate(['notify_inquiries' => ['required', 'boolean']]);

        $user = $request->user();
        $user->update(['notify_inquiries' => $request->boolean('notify_inquiries')]);

        return response()->json(['user' => $user->only('id', 'name', 'email', 'notify_inquiries')]);
    }

    public function testEmail(Request $request): JsonResponse
    {
        try {
            $request->user()->notifyNow(new TestEmail);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Could not send the email: '.$e->getMessage()], 422);
        }

        return response()->json([
            'ok' => true,
            'mailer' => config('mail.default'),
        ]);
    }
}

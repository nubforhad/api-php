<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Auth Controller - রেজিস্ট্রেশন, লগইন, লগআউট পরিচালনা করে
// Laravel Sanctum ব্যবহার করে API Authentication
class AuthController extends Controller
{
    // রেজিস্ট্রেশন - নতুন ইউজার তৈরি করে এবং টোকেন দেয়
    // POST /api/register
    public function register(Request $request): JsonResponse
    {
        // ডাটা ভ্যালিডেশন
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed', // password_confirmation ফিল্ডও পাঠাতে হবে
        ]);

        // ইউজার তৈরি
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Sanctum টোকেন তৈরি - এই টোকেন দিয়ে পরবর্তী API কল করতে হবে
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful! / রেজিস্ট্রেশন সফল!',
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer', // Header এ পাঠাতে হবে: Authorization: Bearer <token>
        ], 201);
    }

    // লগইন - ইমেইল ও পাসওয়ার্ড দিয়ে টোকেন নেয়
    // POST /api/login
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // ইউজার খুঁজে বের করা
        $user = User::where('email', $request->email)->first();

        // পাসওয়ার্ড যাচাই
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['ইমেইল বা পাসওয়ার্ড ভুল / Invalid credentials'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful! / লগইন সফল!',
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    // লগআউট - টোকেন মুছে ফেলে
    // POST /api/logout (Auth Required)
    public function logout(Request $request): JsonResponse
    {
        // বর্তমান টোকেন ডিলিট করা
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully! / লগআউট সফল!',
        ]);
    }

    // প্রোফাইল দেখা - লগইন করা ইউজারের তথ্য
    // GET /api/profile (Auth Required)
    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login and issue token
    public function login(Request $request)
    {
        try {
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                $token = $user->createToken('ati-erp-api')->accessToken;

                // Return token in cookie (HttpOnly + Secure)
                return response()->json([
                    'message' => 'User logged in successfully',
                    'data' => $user,
                    'token' => $token
                ])->cookie(
                    'access_token',
                    $token,
                    60 * 24,         // Lifetime in minutes (1 day)
                    '/',             // Path
                    null,            // Domain (null for localhost, use domain in production)
                    false,           // Secure = false for localhost (set to true in HTTPS)
                    true,            // HttpOnly
                    false,           // Raw
                    'Lax'            // SameSite (or 'Strict' if you prefer)
                );
            }

            return response()->json(['message' => 'Invalid credentials provided.'], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function logout()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            if ($user && $user->token()) {
                $user->token()->revoke();
            }
            // Clear the access_token cookie
            return response()->json([
                'message' => 'User logged out successfully'
            ])->cookie(
                'access_token',
                '',           // empty value
                -1,           // expire immediately
                '/',          // path
                null,         // domain
                false,        // secure (true if using HTTPS in prod)
                true,         // HttpOnly
                false,        // raw
                'Lax'         // SameSite
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getUsers()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $users = User::all();

        return response()->json([
            'logged_user' => $user,
            'users' => $users,
        ], 200);
    }
}

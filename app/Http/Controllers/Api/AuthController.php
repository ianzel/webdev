<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/volunteer/login
     * body: { "email": "...", "password": "..." }
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $volunteer = Volunteer::where('email', $data['email'])->first();

        if (!$volunteer || !Hash::check($data['password'], $volunteer->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Optional: block inactive accounts
        if (($volunteer->status ?? 'Active') !== 'Active') {
            return response()->json([
                'message' => 'Your account is inactive.',
            ], 403);
        }

        // Create Sanctum token
        $token = $volunteer->createToken('volunteer-api')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
            'volunteer' => [
                'id' => $volunteer->id,
                'name' => $volunteer->name,
                'email' => $volunteer->email,
                'contact' => $volunteer->contact,
                'role' => $volunteer->role,
                'status' => $volunteer->status,
            ],
        ]);
    }

    /**
     * POST /api/volunteer/logout
     * Header: Authorization: Bearer <token>
     */
    public function logout(Request $request)
    {
        $user = $request->user(); // Sanctum-authenticated volunteer

        if ($user) {
            // Revoke ONLY current token
            $user->currentAccessToken()?->delete();
        }

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }

    /**
     * GET /api/volunteer/me
     * Header: Authorization: Bearer <token>
     */
    public function me(Request $request)
    {
        $volunteer = $request->user();

        return response()->json([
            'volunteer' => $volunteer,
        ]);
    }
}

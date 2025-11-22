<?php

// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required']
        ]);

        if (!Auth::attempt($cred)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = $request->user();

        // Capabilities/abilities optionnelles
        $token = $user->createToken('mobile', ['orders:read','orders:write'])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}


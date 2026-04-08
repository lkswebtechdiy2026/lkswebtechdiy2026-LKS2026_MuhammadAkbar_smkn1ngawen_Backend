<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class VerifierAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages(['email' => ['Kredensial salah.']]);
        }

        if (!$user->IsVerifier()) {
            return response()->json(['message' => 'Akses ditolak. Anda bukan Verifier.'], 403);
        }

        $token = $user->createToken('verifier_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login Verifier Berhasil',
            'data' => ['user' => $user, 'token' => $token]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Verifier logout berhasil']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest as ApiLoginRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request; // <-- Asegúrate de usar este
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponses;

    public function login(ApiLoginRequest $request)
    {
        $validated = $request->validated(); // <-- CORREGIDO

        if (! Auth::attempt($validated)) {
            return $this->error('Credentials do not match', 401);
        }

        $user = User::where('email', $validated['email'])->first();

        return $this->ok('Authenticated', [
            'token' => $user->createToken('API Token for '.$user->email,
            ['*'],
            now()->addMonth()
            )->plainTextToken,
        ]);
    }

    public function logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();

        return $this->ok('');
    }
}

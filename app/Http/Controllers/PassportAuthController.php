<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PassportAuthController extends Controller
{
    /**
     * Inicio de sesión y creación de token
     */
    public function login(Request $request)
    {
        $data = [
            'user' => $request->user,
            'password' => $request->password
        ];

        if (auth()->attempt($data)) {
            $user = auth()->user();
            $user->role;
            
            if ($user->state == 1) {
                $token = auth()->user()->createToken('LaravelAuthApp')->accessToken;

                return response()->json([
                    'token' => $token,
                    'user' => $user,
                    'message' => 'Sesión iniciada con éxito.'
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Las credenciales se encuentra desactivadas.',
                ], 401);
            }
        } else {
            return response()->json([
                'message' => 'Las credenciales son incorrectas.',
            ], 401);
        }
    }

    /**
     * Cierre de sesión (anular el token)
     */
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return response()->json([
            'message' => 'Session serrada con éxito.'
        ], 200);
    }
}

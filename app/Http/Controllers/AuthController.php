<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'user' => $user->load('rol'),
                'access_token' => $token,
                'token_type' => 'Bearer'
            ]);
        }
        
        return response()->json(['error' => 'Credenciales inválidas'], 401);
    }

    public function register(Request $request)
    {
        // Registro para docentes (ejemplo)
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol_id' => 2, // Rol docente
        ]);

        return response()->json(['user' => $user], 201);
    }
}

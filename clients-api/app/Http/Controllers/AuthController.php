<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Realiza o login do usuário.
     * Retorna um token para autenticação via API.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Verifica as credenciais e se o cliente está ativo
        $client = Client::where('email', $request->email)->first();

        if (!$client || !Hash::check($request->password, $client->password)) {
            throw ValidationException::withMessages([
                'login' => 'Credenciais inválidas.'
            ]);
        }

        if (!$client->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Sua conta está desativada.'
            ]);
        }

        // Autenticar o cliente manualmente
        Auth::login($client);

        // Gerar o token de autenticação usando Sanctum
        $token = $client->createToken('API Token')->plainTextToken;

        return response()->json([
            'message' => 'Login realizado com sucesso!',
            'token' => $token
        ]);
    }

    /**
     * Realiza o logout do usuário.
     * Revoga o token de autenticação.
     */
    public function logout(Request $request)
    {
        // Revogar o token de autenticação
        $request->user()->tokens->each(function ($token) {
            $token->delete();
        });

        return response()->json([
            'message' => 'Logout realizado com sucesso!'
        ]);
    }
}

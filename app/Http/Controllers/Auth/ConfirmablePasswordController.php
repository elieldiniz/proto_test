<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConfirmablePasswordController extends Controller
{
    /**
     * (Opcional) Endpoint para checar se precisa confirmar senha.
     * Pode retornar JSON vazio ou dados se quiser.
     */
    public function show(): JsonResponse
    {
        return response()->json([
            'message' => 'Password confirmation required',
        ]);
    }

    /**
     * Confirma a senha do usuário via API.
     */
    public function store(Request $request): JsonResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return response()->json([
            'message' => 'Password confirmed',
        ]);
    }
}

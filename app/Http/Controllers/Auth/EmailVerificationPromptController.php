<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmailVerificationPromptController extends Controller
{
    /**
     * Retorna status de verificação de e-mail do usuário.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $isVerified = $request->user()->hasVerifiedEmail();

        return response()->json([
            'email_verified' => $isVerified,
        ]);
    }
}

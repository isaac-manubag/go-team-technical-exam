<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\LogoutRequest;
use App\Repositories\Contracts\AuthRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private AuthRepositoryInterface $authRepository)
    {
    }

    /**
     * @throws ValidationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->authRepository->findByEmail($request->email);

        if (!$user || !$this->authRepository->verifyPassword($user, $request->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $this->authRepository->createToken($user, 'auth_token');

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(LogoutRequest $request): JsonResponse
    {
        $this->authRepository->revokeCurrentToken($request->user());

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }
}

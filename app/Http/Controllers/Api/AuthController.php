<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    /**
     * Register a new user and return an access token.
     */
    public function register(StoreUserRequest $request): JsonResponse
    {
        return response()->json(
            $this->authService->register($request->validated()),
            Response::HTTP_CREATED,
        );
    }

    /**
     * Authenticate with credentials and return an access token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $tokenData = $this->authService->login($request->validated());

        if ($tokenData === null) {
            return response()->json(['error' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json($tokenData);
    }

    /**
     * Get the currently authenticated user.
     */
    public function me(): JsonResponse
    {
        return response()->json($this->authService->user());
    }

    /**
     * Invalidate the current access token.
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh the current access token.
     */
    public function refresh(): JsonResponse
    {
        return response()->json($this->authService->refresh());
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(UpdateUserRequest $request): UserResource
    {
        $user = $request->user();

        return new UserResource($this->userService->updateProfile($user, $request->validated()));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    /**
     * List users.
     */
    public function index(): UserCollection
    {
        return new UserCollection($this->userService->all());
    }

    /**
     * Create a user.
     */
    public function store(StoreUserRequest $request): UserResource
    {
        $user = $this->userService->create($request->validated());

        return new UserResource($user);
    }

    /**
     * Show a user.
     */
    public function show(User $user): UserResource
    {
        return new UserResource($this->userService->show($user));
    }

    /**
     * Update a user.
     */
    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        return new UserResource($this->userService->update($user, $request->validated()));
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}

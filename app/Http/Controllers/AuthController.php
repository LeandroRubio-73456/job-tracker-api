<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Register a new user and return an API token.
     */
    public function register(RegisterUserRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'password' => $request->input('password'),
        ]);

        return $this->tokenResponse($user, Response::HTTP_CREATED);
    }

    /**
     * Authenticate a user and return an API token.
     *
     * @throws ValidationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()
            ->where('email', strtolower(trim((string) $request->input('email'))))
            ->first();

        if ($user === null || ! Hash::check((string) $request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['El correo electrónico o la contraseña no son válidos.'],
            ]);
        }

        return $this->tokenResponse($user);
    }

    /**
     * Revoke the current access token.
     */
    public function logout(Request $request): Response
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->noContent();
    }

    /**
     * Build a successful authentication response.
     */
    private function tokenResponse(User $user, int $status = Response::HTTP_OK): JsonResponse
    {
        $token = $user->createToken('job-tracker-web')->plainTextToken;

        return response()->json([
            'data' => (new UserResource($user))->resolve(request()),
            'token' => $token,
        ], $status);
    }
}

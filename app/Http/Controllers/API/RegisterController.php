<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends BaseController
{
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error.', $validator->errors()->toArray(), 422);
        }

        // het User model hasht het wachtwoord (cast 'hashed')
        $user = User::create($request->only(['name', 'email', 'password']));

        return $this->sendResponse($this->tokenData($user), 'User registered successfully.', 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error.', $validator->errors()->toArray(), 422);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return $this->sendError('Unauthorised.', code: 401);
        }

        return $this->sendResponse($this->tokenData($user), 'User logged in successfully.');
    }

    public function logout(Request $request): JsonResponse
    {
        // alleen het token van dit verzoek intrekken
        $request->user()->currentAccessToken()->delete();

        return $this->sendResponse([], 'User logged out successfully.');
    }

    private function tokenData(User $user): array
    {
        return [
            'token' => $user->createToken('api-token')->plainTextToken,
            'name' => $user->name,
        ];
    }
}

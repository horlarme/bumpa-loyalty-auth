<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAccountRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * @tags Account
 */
class CreateAccountController extends Controller
{
    /**
     * Create Account
     *
     * Create a new user account.
     *
     * @unauthenticated
     */
    public function __invoke(CreateAccountRequest $request)
    {
        $user = User::query()
            ->create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);

        return response()->json([
            'user' => new UserResource($user),
            // JWT Authentication Token
            'token' => $user->createToken('auth-token')->plainTextToken,
        ], 201);
    }
}

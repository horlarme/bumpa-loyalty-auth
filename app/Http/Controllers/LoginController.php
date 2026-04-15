<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

/**
 * @tags Account
 */
class LoginController extends Controller
{
    /**
     * Login
     *
     * Login to the application by providing email and password.
     *
     * @unauthenticated
     */
    public function __invoke(LoginRequest $request)
    {
        $user = User::query()
            ->where('email', $request->email)
            ->first();

        abort_if(
            ! $user || ! Hash::check($request->password, $user->password),
            Response::HTTP_UNAUTHORIZED,
            'The provided credentials are incorrect.',
        );

        return response()->json([
            'user' => new UserResource($user),
            // JWT Authentication Token
            'token' => $user->createToken('auth-token')->plainTextToken,
        ]);
    }
}

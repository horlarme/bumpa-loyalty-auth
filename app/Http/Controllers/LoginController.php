<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request)
    {
        $user = User::query()
            ->where('email', $request->email)
            ->first();

        abort_if (
            ! $user || ! Hash::check($request->password, $user->password),
            Response::HTTP_UNAUTHORIZED,
                'The provided credentials are incorrect.',
        );

        return response()->json([
            'user' => new UserResource($user),
            'token' => $user->createToken('auth-token')->plainTextToken,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Request;

/**
 * @tags Account
 */
class CurrentProfileController extends Controller
{
    /**
     * Active User
     *
     * Get the currently logged-in user.
     */
    public function __invoke(
        Request $request,
        #[CurrentUser] User $user,
    ) {
        return new UserResource($user);
    }
}

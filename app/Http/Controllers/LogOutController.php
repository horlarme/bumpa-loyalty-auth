<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Request;

/**
 * @tags Account
 */
class LogOutController extends Controller
{
    /**
     * Log Out
     *
     * Revoke the user's current access token.
     */
    public function __invoke(
        Request $request,
        #[CurrentUser] User $user,
    ) {
        $user->currentAccessToken()->forceDelete();

        return response()->noContent();
    }
}

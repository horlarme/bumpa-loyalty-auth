<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Request;

class LogOutController extends Controller
{
    public function __invoke(
        Request $request,
        #[CurrentUser] User $user,
    )
    {
        $user->currentAccessToken()->forceDelete();

        return response()->noContent();
    }
}

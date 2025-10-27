<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserActivityController extends Controller
{    
    /**
     * Update the last login timestamp for the authenticated user.
     *
     * @param  mixed $request
     * @return void
     */
    public function updateLastLogin(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $user->last_login_at = now();
        $user->save();

        return response()->json([
            'message' => 'Last login time updated successfully.',
            'last_login_at' => $user->last_login_at,
        ]);
    }
}

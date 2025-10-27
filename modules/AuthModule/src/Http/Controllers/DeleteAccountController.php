<?php

namespace Appetiser\Auth\Http\Controllers;

use Appetiser\Auth\Models\User;
use Illuminate\Http\Request;

class DeleteAccountController extends Controller
{
    public function index(Request $request)
    {
        $user = User::where('email', $request->email)->firstOrFail();

        $user->delete();

        return 'Your account has successfully deleted.';
    }
}

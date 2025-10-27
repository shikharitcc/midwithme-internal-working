<?php

namespace Appetiser\Admin\Http\Controllers\Admin;

use App\Enums\ErrorCodes;
use Appetiser\Admin\Http\Controllers\Controller;
use Appetiser\Admin\Http\Resources\AdminResource;
use Appetiser\Admin\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin', [
            'except' => ['login', 'checkEmail'],
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return $this->respondWithError(
                ErrorCodes::INVALID_CREDENTIALS->value,
                Response::HTTP_UNAUTHORIZED,
                ErrorCodes::INVALID_CREDENTIALS->getDescription(),
            );
        }

        $token = $admin->createToken($request->header('user-agent'))->plainTextToken;

        return response()->json([
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => now()->addMinutes(config('jwt.ttl')),
                'user' => AdminResource::make($admin),
            ],
        ], 200)->header('Authorization', $token);
    }

    public function checkEmail(Request $request): JsonResource
    {
        $request->validate(['email' => 'required|email']);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin) {
            return $this->respondWithError(
                ErrorCodes::EMAIL_NOT_FOUND->value,
                404,
                ErrorCodes::EMAIL_NOT_FOUND->getDescription(),
            );
        }

        return JsonResource::make(['email' => $request->email]);
    }

    public function me(): AdminResource
    {
        return AdminResource::make(admin());
    }

    public function logout()
    {
        admin()->tokens()->delete();

        return response()->json(['message' => 'Successfully logged out']);
    }
}

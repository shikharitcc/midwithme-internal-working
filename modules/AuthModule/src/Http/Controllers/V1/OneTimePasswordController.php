<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Requests\GenerateOTPRequest;
use Appetiser\Auth\Support\OneTimePassword\InteractsWithOneTimePassword;
use Appetiser\Auth\Support\ValidatesPhone;
use Illuminate\Http\JsonResponse;

class OneTimePasswordController extends Controller
{
    use InteractsWithOneTimePassword;
    use ValidatesPhone;

    /**
     * Handle the incoming request.
     */
    public function generate(GenerateOTPRequest $request): JsonResponse
    {
        $payload = $request->validated();

        $this->sendOneTimePassword($this->uncleanPhoneNumber($payload['phone_number']));

        return $this->respondWithEmptyData();
    }
}

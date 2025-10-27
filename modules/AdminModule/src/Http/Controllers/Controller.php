<?php

namespace Appetiser\Admin\Http\Controllers;

use App\Enums\ErrorCodes;
use App\Support\Response\ReturnsResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;

/**
 * @method JsonResponse respondWithToken(string $token, mixed $user, int $statusCode = 200)
 * @method JsonResponse respondWithEmptyData(int $statusCode = 200)
 */
abstract class Controller extends \Illuminate\Routing\Controller
{
    use AuthorizesRequests;
    use ReturnsResponse {
        respondWithError as respondWithErrorTrait;
    }

    protected function respondWithError(
        string $errorCode,
        int $statusCode = 400,
        ?string $message = null,
        array $metadata = []
    ): JsonResponse {
        return $this->respondWithErrorTrait(
            $errorCode,
            $statusCode,
            $message ?: ErrorCodes::tryFrom($errorCode)->getDescription(),
            $metadata
        );
    }
}

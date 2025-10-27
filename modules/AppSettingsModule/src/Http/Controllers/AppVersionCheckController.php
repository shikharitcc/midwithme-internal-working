<?php

namespace Appetiser\AppSettings\Http\Controllers;

use Appetiser\AppSettings\Http\Requests\AppVersionCheckRequest;
use Appetiser\AppSettings\Http\Resources\AppVersionResource;
use Appetiser\AppSettings\Models\AppVersion;
use Appetiser\AppSettings\Settings\Traits\InteractsWithPlatformSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AppVersionCheckController extends Controller
{
    use InteractsWithPlatformSettings;

    public function __invoke(AppVersionCheckRequest $request): JsonResponse|AppVersionResource
    {
        $data = $request->validated();

        $result = AppVersion::query()
            ->where('platform', $data['platform'])
            ->where('version', $data['version'])
            ->first();

        if (blank($result)) {
            return response()->json([], Response::HTTP_NOT_FOUND);
        }

        return AppVersionResource::make($result);
    }
}

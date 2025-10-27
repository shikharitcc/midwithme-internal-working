<?php

namespace Appetiser\Blocking\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Support\Models;
use Appetiser\Blocking\Http\Requests\Block\BlockRequest;
use Appetiser\Blocking\Http\Requests\Block\UnblockRequest;
use Appetiser\Blocking\Models\Traits\CanBeBlocked;
use Illuminate\Http\JsonResponse;

class BlockController extends Controller
{
    public function block(BlockRequest $request): JsonResponse
    {
        $blockedClass = Models::getModelFromAlias($request->input('blocked_type'));
        /** @var CanBeBlocked $blocked */
        $blocked = $blockedClass::findOrFail($request->get('blocked_id'));
        $blocked->blockFor($request->user());

        return $this->respondWithEmptyData();
    }

    public function unblock(UnblockRequest $request): JsonResponse
    {
        $blockedClass = Models::getModelFromAlias($request->input('blocked_type'));
        /** @var CanBeBlocked $blocked */
        $blocked = $blockedClass::findOrFail($request->input('blocked_id'));
        $blocked->unblockFor($request->user());

        return $this->respondWithEmptyData();
    }
}

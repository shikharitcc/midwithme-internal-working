<?php

namespace Appetiser\Blocking\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Support\Models;
use Appetiser\Blocking\Http\Resources\BlockedResource;
use Appetiser\Blocking\Models\Blocked;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class BlockedListController extends Controller
{
    public function __invoke()
    {
        $blockedEntities = QueryBuilder::for(Blocked::class)
            ->allowedFilters(
                AllowedFilter::callback('type', function ($query, $value) {
                    $query->whereBlockedType(Models::getModelFromAlias($value));
                })
            )
            ->with('blocked')
            ->whereBlockerId(request()->user()->id)
            ->whereBlockerType(request()->user()::class)
            ->latest()
            ->paginate(request()->perPage());

        return BlockedResource::collection($blockedEntities);
    }
}

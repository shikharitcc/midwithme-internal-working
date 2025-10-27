<?php

namespace Appetiser\Blocking\Http\Resources;

use App\Support\Models;
use Appetiser\Blocking\Models\Blocked;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use ReflectionClass;

class BlockedResource extends JsonResource
{
    /**
     * @var Blocked
     */
    public $resource;

    public function toArray($request): array
    {

        $type = (new ReflectionClass($this->blocked_type))->getShortName();
        $type = Str::of($type)->snake()->value();

        return [
            'id' => $this->resource->id,
            'created_at' => $this->resource->created_at,
            'type' => $type,
            'blocked' => Models::getResource($this->resource->blocked),
        ];
    }
}

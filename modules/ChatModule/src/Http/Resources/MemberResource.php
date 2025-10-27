<?php

namespace Appetiser\Chat\Http\Resources;

use App\Http\Resources\V2\UserResource;
use App\Support\Models;
use Appetiser\Auth\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'model_type' => $this->model_type,
            'model_id' => $this->model_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'last_read_at' => $this->last_read_at,
            'meta' => $this->meta,
            'role_set_by' => $this->whenLoaded('roleSetBy', function () {
                return Models::getResource($this->roleSetBy);
            }),
            'model' => $this->whenLoaded('model', function () {
                return match ($this->model_type) {
                    (new User)->getMorphClass() => UserResource::make($this->model),
                    default => null
                };
            }),
        ];
    }
}

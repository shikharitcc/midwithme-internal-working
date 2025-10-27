<?php

namespace Appetiser\PreSigned\Rules;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Appetiser\PreSigned\Http\Requests\AttachMultipleMediaRequest;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class MediaAvailable implements ValidationRule
{
    protected $request;

    protected $errorMessage;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Retrieve the authenticated user
        /** @var User $user */
        $user = $this->request->user();

        $hasSingleMediaId = $this->request->has(AttachMultipleMediaRequest::MEDIA_ID);
        $hasMultipleMediaIds = $this->request->has(AttachMultipleMediaRequest::MEDIA_IDS);

        if (! $hasSingleMediaId && ! $hasMultipleMediaIds) {
            $this->errorMessage = 'One or more media items are not available';
            $fail($this->errorMessage);
        }

        $mediaIds = [];
        if ($hasSingleMediaId) {
            $mediaIds[] = $this->request->input(AttachMultipleMediaRequest::MEDIA_ID);
            $this->errorMessage = 'Media is not available';
        }
        if ($hasMultipleMediaIds) {
            $mediaIds = array_merge($mediaIds, $this->request->input(AttachMultipleMediaRequest::MEDIA_IDS));
            $this->errorMessage = 'One or more media items are not available';
        }

        // Fetch media records that are unassigned and belong to the authenticated user
        $mediaRecords = Media::whereIn('id', $mediaIds)
            ->where('collection_name', MediaCollectionType::UNASSIGNED)
            ->where('model_type', $user->getMorphClass())
            ->where('model_id', $user->id)
            ->get();

        // Find the IDs of the media that were not found
        $foundMediaIds = $mediaRecords->pluck('id')->toArray();
        $missingMediaIds = array_diff($mediaIds, $foundMediaIds);

        // Check if we fetched all requested media records
        if (! empty($missingMediaIds)) {
            $fail($this->errorMessage);
        }
    }
}

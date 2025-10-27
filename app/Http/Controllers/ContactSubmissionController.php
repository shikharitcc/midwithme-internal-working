<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactSubmissionRequest;
use App\Models\ContactSubmission;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\PreSigned\Services\CanAttachMedia;

class ContactSubmissionController extends Controller
{
    use CanAttachMedia;

    public function __invoke(ContactSubmissionRequest $request)
    {
        ContactSubmission::create($request->validated());

        // $this->attachRequestMediaByIdsTo($contactSubmission, $request, MediaCollectionType::CONTACT_SUBMISSION);

        return $this->respondWithEmptyData();
    }
}

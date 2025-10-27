<?php

namespace App\Http\Controllers;

use App\Http\Requests\HelpCentreRequest;
use App\Models\HelpCentre;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\PreSigned\Services\CanAttachMedia;

class HelpCentreController extends Controller
{
    use CanAttachMedia;

    public function __invoke(HelpCentreRequest $request)
    {
        $helpCenter = HelpCentre::create([...$request->validated(), 'user_id' => auth()->id()]);

        foreach ($request->file('attachments', []) as $attachment) {
            $helpCenter->addMedia($attachment)->toMediaCollection(MediaCollectionType::HELP_CENTRE);
        }

        $this->attachRequestMediaByIdsTo($helpCenter, $request, MediaCollectionType::HELP_CENTRE);

        return $this->respondWithEmptyData();
    }
}

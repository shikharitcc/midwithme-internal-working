<?php

namespace Appetiser\PreSigned\Http\Controllers\V1;

use App\Support\Response\ReturnsResponse;
use Appetiser\PreSigned\Enums\ErrorCodes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class CancelS3UploadSignedUrlController extends Controller
{
    use ReturnsResponse;

    private Media $media;

    private $user;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Cancel upload
     */
    public function __invoke(Media $media, Request $request)
    {
        $this->media = $media;
        $this->user = $request->user();

        if (! $this->mediaIsUnassignedAndOwnedByUser()) {
            return $this->respondWithError(ErrorCodes::FORBIDDEN, Response::HTTP_FORBIDDEN);
        }

        $media->delete();

        return $this->respondWithEmptyData();
    }

    private function mediaIsUnassignedAndOwnedByUser()
    {
        return $this->media->collection_name === 'unassigned' && $this->media?->model?->is($this->user);
    }
}

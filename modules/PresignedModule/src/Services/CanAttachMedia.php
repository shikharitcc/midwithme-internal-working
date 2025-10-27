<?php

namespace Appetiser\PreSigned\Services;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Appetiser\PreSigned\Http\Requests\AttachMultipleMediaRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

trait CanAttachMedia
{
    protected function attachMediaByIdTo(Model $model, $mediaId, $collection_name): ?Media
    {
        /** @var User */
        $user = request()->user();

        $media = Media::findOrFail($mediaId);

        if (! $media->model->is($user)) {
            return null;
        }

        $media->update([
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->id,
            'collection_name' => $collection_name,
        ]);

        return $media;
    }

    protected function attachRequestMediaByIdsTo(Model $model, Request $request, $collection_name)
    {
        /** @var User */
        $user = request()->user();

        $hasSingleMediaId = $request->has(AttachMultipleMediaRequest::MEDIA_ID);
        $hasMultipleMediaIds = $request->has(AttachMultipleMediaRequest::MEDIA_IDS);

        if (! $hasSingleMediaId && ! $hasMultipleMediaIds) {
            return;
        }

        $mediaQuery = Media::whereModelType($user->getMorphClass())
            ->whereModelId($user->id)
            ->whereCollectionName(MediaCollectionType::UNASSIGNED)
            ->when($hasSingleMediaId,
                fn ($query) => $query->whereId($request->input(AttachMultipleMediaRequest::MEDIA_ID))
            )
            ->when($hasMultipleMediaIds,
                fn ($query) => $query->whereIn('id', $request->input(AttachMultipleMediaRequest::MEDIA_IDS))
            );

        throw_if(! $mediaQuery->count(), new NotFoundHttpException('Media not found'));

        $mediaQuery->update([
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->id,
            'collection_name' => $collection_name,
        ]);

    }
}

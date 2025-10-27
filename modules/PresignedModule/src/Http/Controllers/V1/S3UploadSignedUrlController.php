<?php

namespace Appetiser\PreSigned\Http\Controllers\V1;

use Appetiser\PreSigned\Http\Requests\CompleteMultipartSignedUploadRequest;
use Appetiser\PreSigned\Http\Requests\S3UploadSignedUrlRequest;
use Appetiser\PreSigned\Services\AWS\AwsS3Client;
use Illuminate\Routing\Controller;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class S3UploadSignedUrlController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function generate(S3UploadSignedUrlRequest $request, AwsS3Client $awsS3Client)
    {
        $fileInfo = pathinfo($request->file_name);
        $fileName = data_get($fileInfo, 'filename');

        $media = Media::create([
            'name' => $fileName,
            'collection_name' => 'unassigned',
            'model_type' => $request->user()->getMorphClass(),
            'model_id' => $request->user()->id,
            'file_name' => md5(uniqid($fileName.now()->getTimestamp())).'.'.data_get($fileInfo, 'extension'),
            'mime_type' => $request->mime_type,
            'size' => $request->size,
            'disk' => config('media-library.disk_name'),
            'conversions_disk' => config('media-library.disk_name'),
            'manipulations' => [],
            'custom_properties' => [],
            'generated_conversions' => [],
            'responsive_images' => [],
        ]);

        if ($request->has('multipart') && $request->multipart) {
            $parts = $request->get('parts');
            $urls = $awsS3Client->generateMultipartUploadPresignedUrl($media->getPath(), $parts);

            return response()->json(['data' => [
                'id' => $media->id,
                ...$urls,
            ]]);
        }

        $url = $awsS3Client->generateUploadPresignedUrl($media->getPath(), [
            'mime_type' => $request->get('mime_type'),
        ]);

        return response()->json(['data' => ['id' => $media->id, 'url' => $url]]);
    }

    /**
     * Complete multipart upload
     */
    public function complete(CompleteMultipartSignedUploadRequest $request, AwsS3Client $awsS3Client)
    {
        $media = Media::findOrFail($request->media_id);

        $data = $awsS3Client->completeMultipartUpload(
            $media->getPath(),
            $request->upload_id,
            $request->parts,
        );

        return response()->json([
            'data' => $data,
        ]);
    }
}

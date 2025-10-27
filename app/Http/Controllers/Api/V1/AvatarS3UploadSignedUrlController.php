<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvatarS3UploadSignedUrlRequest;
use Appetiser\Media\Models\Media;
use Appetiser\PreSigned\Services\AWS\AwsS3Client;

class AvatarS3UploadSignedUrlController extends Controller
{
    public function generate(AvatarS3UploadSignedUrlRequest $request, AwsS3Client $awsS3Client)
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
}

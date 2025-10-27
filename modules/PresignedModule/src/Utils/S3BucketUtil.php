<?php

namespace Appetiser\PreSigned\Utils;

use Aws\Exception\MultipartUploadException;
use Aws\S3\Exception\S3Exception;
use Aws\S3\MultipartUploader;
use Aws\S3\S3Client;
use Carbon\Carbon;

class S3BucketUtil
{
    public const EXTENSION_S3 = '.m3u8';

    public const VIDEO_EXTENSION = '.mp4';

    private $s3Client;

    public string $error_message = '';

    public function __construct()
    {
        $this->s3Client = new S3Client([
            'credentials' => [
                'key' => config('aws.access_key'),
                'secret' => config('aws.secret_key'),
            ],
            'region' => config('aws.region'),
            'version' => 'latest',
        ]);
    }

    // note: $source_path can be a local file OR a URL
    public function putToS3(string $destination_path, string $source_path, ?string $content_type = null): bool
    {
        $uploader = new MultipartUploader($this->s3Client, $source_path, [
            'bucket' => config('aws.source'),
            'key' => $destination_path,
            'Body' => fopen($source_path, 'r+'),
        ], ['CacheControl' => 'max-age=3600']);

        try {
            $uploader->upload();
            $result = 'Upload complete';
        } catch (MultipartUploadException $e) {
            $result = $e->getMessage();
        }

        return $result;
    }

    public function generateURL(string $s3_path): ?string
    {
        $command = $this->s3Client->getCommand('GetObject', [
            'Bucket' => config('aws.source'),
            'Key' => $s3_path,
        ]);

        $request = $this->s3Client->createPresignedRequest($command, Carbon::now()->addMinutes(10));

        return (string) $request->getUri();
    }

    public function downloadObject(string $s3_path, string $file_name): ?string
    {
        $options = [
            'ResponseContentDisposition' => 'attachment; filename= '.$file_name,
            'Content-Type' => 'application/octet-stream',
        ];

        try {
            return $this->s3Client->temporaryUrl($s3_path, Carbon::now()->addMinutes(5), $options);
        } catch (S3Exception $e) {
            throw new \ErrorException($e);
            $this->error_message = $e->getMessage();
        }

        return null;
    }

    //TODO: create new PR to adjust the codes for blueink loan agreement downloads (downloadObject)
    public function reportDownloadObject(string $s3_path, string $file_name): ?string
    {
        $options = [
            'ResponseContentDisposition' => 'attachment; filename="'.$file_name.'"',
            'Content-Type' => 'application/octet-stream',
        ];

        try {
            return $this->s3Client->temporaryUrl($s3_path, Carbon::now()->addMinutes(5), $options);
        } catch (S3Exception $e) {
            throw new \ErrorException($e);
        }

        return null;
    }

    public function fileExist(string $path): bool
    {
        return $this->s3Client->has($path);
    }

    public function url(string $path): string
    {
        return $this->s3Client->url($path);
    }

    public function getImage(string $path): string
    {
        $blob_data = $this->s3Client->get($path);
        $mime_encoding = 'data:image/png;base64,';

        return $mime_encoding.base64_encode($blob_data);
    }
}

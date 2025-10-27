<?php

namespace Appetiser\PreSigned\Services\AWS;

use Aws\S3\S3Client;

class AwsS3Client
{
    protected S3Client $s3Client;

    private string $bucket;

    public function __construct(S3Client $s3Client)
    {
        $this->s3Client = $s3Client;
        $this->bucket = config('filesystems.disks.s3.bucket');
    }

    /**
     * Create presigned url base on key
     */
    public function generatePreSignedUrl(string $key, int $expiresInMinutes = 30): string
    {
        $cmd = $this->s3Client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key' => $key,
        ]);

        $request = $this->s3Client->createPresignedRequest($cmd, "+$expiresInMinutes minutes");

        return (string) $request->getUri();
    }

    /**
     * Generate presigned url for upload
     */
    public function generateUploadPresignedUrl(string $key, array $options, int $expiresInMinutes = 30): string
    {
        $cmd = $this->s3Client->getCommand('PutObject', [
            'Bucket' => $this->bucket,
            'Key' => $key,
            'ContentType' => data_get($options, 'mime_type'),
            '@use_accelerate_endpoint' => true,
        ]);

        $request = $this->s3Client->createPresignedRequest($cmd, "+$expiresInMinutes minutes");

        return (string) $request->getUri();
    }

    /**
     * Generate signed url for multipart uploads
     */
    public function generateMultipartUploadPresignedUrl(string $key, int $parts): array
    {
        $urls = [];

        $uploadId = $this->s3Client
            ->createMultipartUpload([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ])
            ->get('UploadId');

        for ($partNumber = 1; $partNumber <= $parts; $partNumber++) {
            $cmd = $this->s3Client->getCommand('UploadPart', [
                'Bucket' => $this->bucket,
                'Key' => $key,
                'UploadId' => $uploadId,
                'PartNumber' => $partNumber,
                'Method' => 'PUT',
                '@use_accelerate_endpoint' => true,
            ]);

            $request = $this->s3Client->createPresignedRequest($cmd, '+1 hour');

            $urls[] = (string) $request->getUri();
        }

        return [
            'urls' => $urls,
            'upload_id' => $uploadId,
        ];
    }

    /**
     * Complete multipart upload by stiching uploaded parts
     */
    public function completeMultipartUpload(string $key, string $uploadId, array $parts): mixed
    {
        $result = $this->s3Client->completeMultipartUpload([
            'Bucket' => $this->bucket,
            'Key' => $key,
            'UploadId' => $uploadId,
            'MultipartUpload' => [
                'Parts' => $parts,
            ],
            '@use_accelerate_endpoint' => true,
        ]);

        return $result->get('Location');
    }
}

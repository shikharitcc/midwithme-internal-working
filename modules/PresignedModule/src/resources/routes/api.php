<?php

use Appetiser\PreSigned\Http\Controllers\V1\CancelS3UploadSignedUrlController;
use Appetiser\PreSigned\Http\Controllers\V1\S3UploadSignedUrlController;
use Illuminate\Support\Facades\Route;

Route::post('s3-upload-signed-url/generate', [S3UploadSignedUrlController::class, 'generate']);
Route::post('s3-upload-signed-url/complete', [S3UploadSignedUrlController::class, 'complete']);
Route::delete('s3-upload-signed-url/{media}', CancelS3UploadSignedUrlController::class);

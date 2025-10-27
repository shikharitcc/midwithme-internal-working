# Pre-signed Module

## What?

The Presigned URL module is used for implementing S3 pre-signed url uploads for your baseplate-core laravel application.

Presigned url uploads work by pre generating a signed url from AWS, and passing it on to the client for it to upload directly to S3.

Route Additions:
- `POST` ...`/api/v1/s3-upload-signed-url/generate`
- `POST` ...`/api/v1/s3-upload-signed-url/complete`

## Prerequisites

-   baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)
-   MediaModule (https://gitlab.com/appetiser/baseplate/backend/media-module)

## Installation

1. php artisan lego:install PreSigned
2. Register the module service provider in config/concord.php

    ```php
    'modules' => [
        \Appetiser\PreSigned\Providers\ModuleServiceProvider::class,
    ],
    ```

3. php artisan migrate

## Usage

### Configuration Settings
#### Environment

`STALE_UNASSIGNED_MEDIA_AGE` - To override the age considered as stale for unassigned media, specify this variable with a value of the age. e.g. `"30 days"`, by default it is set to `"90 days"`.


#### Module Configuration

`stale_unassigned_media_age` - This configuration pulls from the environment variable as mentioned above, and specifies the default value if environment variable is not defined.
`allowed_model_mime_types` - An array of `class` => `array of whitelisted mimetypes` allowed for specific models.
In the example below, when generating presigned urls and specifying `user` as the model, it will only allow `image/jpeg' or 'application/pdf' mime types.
```php
'allowed_model_mime_types' => [
    Appetiser\Auth\Models\User::class => [
        'image/jpeg',
        'application/pdf'
    ]
]
```

`allowed_mime_types` - An array of `class` => `array of whitelisted mimetypes` allowed if no model is specified when generating the presigned urls.
In this example, when generating presigned urls and no model is specified, it will only allow `image/jpeg' or 'application/pdf' mime types.
```php
'allowed_mime_types' => [
    'image/jpeg',
    'application/pdf'
],
```

#### Attaching an uploaded media to specific entities

Depending on the project requirements, you'd eventually need to attach a media to a particular entity. For example, user avatars, job ad photos, report or issue screenshots, etc.

- `POST` ...`api/v1/auth/profile/avatar`
- `POST` ...`api/v1/jobs`
- `POST` ...`api/v1/reports`
- `POST` ...`api/v1/issues`

It's up to the developer as what the endpoint will be, but we recommend to append an `/attachMedia` suffix for existing endpoints that needs attachment. Let's consider the sample endpoints above and redefine it below

- `POST` ...`api/v1/auth/profile/avatar/attach-media`
- `POST` ...`api/v1/jobs/attach-media`
- `POST` ...`api/v1/reports/attach-media`
- `POST` ...`api/v1/issues/attach-media`

And in the controller that handles the endpoint, to do 3 things:
- Use  `CanAttachMedia` trait
- For restricting single media attachment only (e.g. avatar)
    - Use `AttachMediaRequest` in the method arguments
    - Call `attachMediaByIdTo` method and provide the
        - model it is supposed to attach
        - the id of the media (from the upload)
        - and the new collection name to use for the media
- For supporting one or multiple media attachments (e.g. product photos)
    - Use `AttachMultipleMediaRequest` in the method arguments
    - Call `attachRequestMediaByIdsTo` method and provide the
        - model it is supposed to attach
        - the request instance
        - and the new collection name to use for the media

Let's consider the code below:

*Single Media Attachment*
```php
...
use Appetiser\PreSigned\Services\CanAttachMedia;
use Appetiser\PreSigned\Http\Requests\AttachMediaRequest;
...

class ProfileAttachMediaController extends Controller
{
    use CanAttachMedia;

    public function attach(AttachMediaRequest $request)
    {
        ...
        $this->attachMediaByIdTo($request->user(), $request->mediaId, MediaCollectionType::AVATAR);
        ...
    }
    ...
}
```

*Multiple Attachment*
```php
...
use Appetiser\PreSigned\Services\CanAttachMedia;
use Appetiser\PreSigned\Http\Requests\AttachMultipleMediaRequest;
...

class ProductAttachMediaController extends Controller
{
    use CanAttachMedia;

    public function attach(AttachMultipleMediaRequest $request)
    {
        ...
        $this->attachRequestMediaByIdsTo($request->user(), $request, MediaCollectionType::AVATAR);
        ...
    }
    ...
}
```

### Flow
#### 1 - Have the client call the generate endpoint

`POST` ...`/api/v1/s3-upload-signed-url/generate`

Client calls the generate endpoint and receive the url(s) that will be used to directly upload to S3 instead of direct to server. Depending on the project requirements, generation can be a single or a multipart(single file split into parts) urls. See Postman documentation links:
- Generate a single presigned url: https://appetiser.postman.co/workspace/Baseplate~85aba2c5-d09c-489b-8ba4-134a2ec0bbbb/request/6908763-ed0ebb63-734b-4b40-8181-984ef850f644?ctx=documentation
- Generate a multipart presigned url: https://appetiser.postman.co/workspace/Baseplate~85aba2c5-d09c-489b-8ba4-134a2ec0bbbb/request/6908763-c68c12e8-9668-45f6-aea3-45424c4d5386?ctx=documentation

##### Under the hood

The upon generation, the backend will create a media record in the database that would represent the file. The `id` will be included in the response. This `id` will be used later for attaching the media to entities, or when canceling the whole procedure.

#### 2 - Have the client upload the file directly to S3

After receiving the response with the id and url(s), the client can then proceed to upload the file contents using `PUT` method and payload as binary, and specify thesame `Content-Type` header thesame as `mime_type` when the generate endpoint was called.

#### 3 - Have the client complete the upload if it was a multipart generated request

If the generated request was a single file, you can skip this step.

If the generated request was multipart, after uploading all the parts to S3, calling the `complete` endpoint is required so as to assemble the parts back to a single file in S3.

- Complete a multipart: https://appetiser.postman.co/workspace/Baseplate~85aba2c5-d09c-489b-8ba4-134a2ec0bbbb/request/6908763-5d815c86-4336-409e-a008-4a596a76eb87?ctx=documentation



#### 4 - Attaching uploaded media to entity

As mentioned in the above section of **Attaching an uploaded media to specific entities**, it will be up to the project requirements on which endpoints should implement media attachments.

Let's take for example we've already implemented the controller and endpoint for attaching a user avatar, the client will be calling this endpoint:

`https://{{API_URL}}/auth/profile/avatar/attach`
Request Body (represented in json)
```json
{
    "media_id": 24
}
```



##### Cancelling an already uploaded media
In case the user had a change of mind and decided to cancel submitting a form but the media has already been uploaded to S3, the client should call the Cancel endpoint in order to delete the uploaded media. If the client doesn't call it, the scheduler will purge it when it reaches stale age.

- Cancel an uploaded media: https://appetiser.postman.co/workspace/Baseplate~85aba2c5-d09c-489b-8ba4-134a2ec0bbbb/request/6908763-20885db4-24be-4351-88ad-6d9f68d01f11?ctx=documentation


### Stale Unassigned Media Cleanup

#### Artisan Command

There's a `PurgeStaleUnassignedMedia` command that you can use to manually cleanup stale unassigned media files. To execute

```
php artisan media:purge-stale-unassigned --no-confirm -q
```

It will present the number of stale media, the stale age used as criteria (by default it is `90 days`), and will ask for confirmation to proceed. You can specify the stale age in your project's environment file as variable

```
STALE_UNASSIGNED_MEDIA_AGE="30 days"
```

#### Scheduler

The module also registers a scheduler that runs daily. See the boot function `ModuleServiceProvider.php`


## Support

If you have any concerns please feel free to share it with us! Contact us
@ [jhenrie.bargola@appetiser.com.au](mailto:jhenrie.bargola@appetiser.com.au)

## Roadmap

There are no planned additional features for this module yet.

## Authors and acknowledgment

Author: [Jhenrie Bargola](mailto:jhenrie.bargola@appetiser.com.au)

Contributors:

-   [Wilmon Agulo](mailto:wilmon.agulo@appetiser.com.au)

## Licenses

Copyright 2023 Appetiser Pty Ltd

Licensed under the Apache License, Version 2.0 (the "License"); you may not use this file except in compliance with the
License. You may
obtain a copy of the License at

https://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software distributed under the License is distributed on an "
AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the License for the specific language
governing permissions and
limitations under the License.

<?php

namespace Appetiser\AppSettings\Http\Controllers\Admin\Settings;

use Appetiser\AppSettings\Http\Controllers\Controller;
use Appetiser\AppSettings\Http\Requests\Admin\Settings\GetDigitalDistributionRequest;
use Appetiser\AppSettings\Http\Requests\Admin\Settings\StoreDigitalDistributionRequest;
use Appetiser\AppSettings\Settings\Traits\InteractsWithPlatformSettings;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class DigitalDistributionController extends Controller
{
    use InteractsWithPlatformSettings;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(GetDigitalDistributionRequest $request): JsonResource
    {
        $data = $request->validated();

        $settings = $this->getPlatformSettings($data['platform']);

        return JsonResource::make([
            'platform' => $data['platform'],
            'store_url' => data_get($settings, 'store_url'),
        ]);
    }

    public function store(StoreDigitalDistributionRequest $request): Response
    {
        $data = $request->validated();

        $settings = $this->getPlatformSettings($data['platform']);

        $settings->store_url = $data['store_url'];
        $settings->save();

        return response()->noContent(201);
    }
}

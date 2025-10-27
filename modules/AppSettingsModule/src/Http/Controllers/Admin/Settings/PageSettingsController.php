<?php

namespace Appetiser\AppSettings\Http\Controllers\Admin\Settings;

use Appetiser\AppSettings\Enums\Pages;
use Appetiser\AppSettings\Http\Controllers\Controller;
use Appetiser\AppSettings\Http\Requests\Admin\Settings\StorePageSettingsRequest;
use Appetiser\AppSettings\Settings\PageSettings;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class PageSettingsController extends Controller
{
    protected PageSettings $pageSettings;

    public function __construct(PageSettings $pageSettings)
    {
        $this->middleware('auth');
        $this->pageSettings = $pageSettings;
    }

    public function index(): AnonymousResourceCollection
    {
        $collection = collect(Pages::getValues())
            ->map(function ($page) {
                return [
                    'type' => $page,
                    'content' => data_get($this->pageSettings, $page),
                ];
            });

        return JsonResource::collection($collection);
    }

    public function show(string $pageType): JsonResource
    {
        return JsonResource::make([
            'type' => $pageType,
            'content' => data_get($this->pageSettings, $pageType),
        ]);
    }

    public function store(StorePageSettingsRequest $request): Response
    {
        $data = $request->validated();

        data_set($this->pageSettings, $data['type'], $data['content']);
        $this->pageSettings->save();

        return response()->noContent(201);
    }
}

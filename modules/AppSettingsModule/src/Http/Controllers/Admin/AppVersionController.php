<?php

namespace Appetiser\AppSettings\Http\Controllers\Admin;

use Appetiser\AppSettings\Http\Controllers\Controller;
use Appetiser\AppSettings\Http\Requests\Admin\StoreAppVersionRequest;
use Appetiser\AppSettings\Http\Requests\Admin\UpdateAppVersionRequest;
use Appetiser\AppSettings\Http\Resources\AppVersionResource;
use Appetiser\AppSettings\Models\AppVersion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AppVersionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): AnonymousResourceCollection
    {
        $collection = QueryBuilder::for(AppVersion::class)
            ->allowedFilters([
                AllowedFilter::exact('platform'),
            ])
            ->allowedSorts('created_at', 'version')
            ->defaultSort('-created_at')
            ->get();

        return AppVersionResource::collection($collection);
    }

    public function store(StoreAppVersionRequest $request): AppVersionResource
    {
        $appVersion = AppVersion::create($request->validated());

        return AppVersionResource::make($appVersion);
    }

    public function update(UpdateAppVersionRequest $request, int $id): AppVersionResource
    {
        $appVersion = AppVersion::query()
            ->findOrFail($id);

        $appVersion->update($request->validated());

        return AppVersionResource::make($appVersion);
    }

    public function destroy(int $id): Response
    {
        AppVersion::query()
            ->whereKey($id)
            ->delete();

        return response()->noContent();
    }
}

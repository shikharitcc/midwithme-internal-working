<?php

namespace Appetiser\AppSettings\Http\Controllers;

use Appetiser\AppSettings\Settings\PageSettings;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PagesController extends Controller
{
    public function __invoke(Request $request, PageSettings $pageSettings, string $pageType)
    {
        $content = data_get($pageSettings, $pageType);

        if ($request->input('raw')) {
            return JsonResource::make([
                'type' => $pageType,
                'content' => $content,
            ]);
        }

        if (Str::contains($request->url(), 'api')) {
            return $content;
        }

        return view("app-settings::$pageType", [
            'content' => $content,
            'source' => config('appetiser.app_settings.page_source'),
        ]);
    }
}

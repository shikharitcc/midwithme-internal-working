<?php

namespace Appetiser\SearchLocation\Http\Controllers\V1;

use Appetiser\SearchLocation\Facades\Places;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Controller;

class PlaceController extends Controller
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'input' => 'required|string',
            'include_non_full' => 'boolean',
        ]);

        $params = $request->except('input');
        if (! $request->get('include_non_full')) {
            $params = array_merge(
                $params,
                ['types' => 'address']
            );
        }

        $predictions = Places::autocomplete($request->input('input'), $params);

        return JsonResource::collection($predictions);
    }

    public function nearbySearch(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'lat' => 'required',
            'lng' => 'required',
        ]);

        $places = Places::nearbyCoordinates(
            floatval($request->input('lat')),
            floatval($request->input('lng')),
            intval($request->input('radius', 20000))
        );

        return JsonResource::collection($places);
    }

    public function placeDetails(string $placesId): JsonResource
    {
        $place = Places::getPlaceDetails($placesId);

        return JsonResource::make($place);
    }
}

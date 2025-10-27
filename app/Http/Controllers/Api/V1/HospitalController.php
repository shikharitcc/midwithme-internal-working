<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DontKnowYetOption;
use App\Http\Controllers\Controller;
use App\Http\Resources\HospitalResource;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class HospitalController extends Controller
{
    public function __invoke(Request $request)
    {
        $hospitals = QueryBuilder::for(Hospital::class)
            ->allowedFilters([
                AllowedFilter::scope('search')->ignore(null),
            ])
            ->defaultSort('created_at')
            ->paginate($request->perPage());

        if ($request->include_dont_know_yet_option) {
            $dontKnowYetOption = (object) [
                'id' => DontKnowYetOption::ID,
                'name' => DontKnowYetOption::NAME,
                'unit_code' => null,
                'latitude' => null,
                'longitude' => null,
                'created_at' => null,
            ];

            $hospitals = $hospitals->prepend($dontKnowYetOption);
        }

        return HospitalResource::collection($hospitals);
    }
}

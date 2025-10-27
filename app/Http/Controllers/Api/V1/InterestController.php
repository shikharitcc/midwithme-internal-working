<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\InterestResource;
use App\Models\Interest;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class InterestController extends Controller
{
    public function __invoke(Request $request)
    {
        $interests = QueryBuilder::for(Interest::class)
            ->defaultSort('created_at')
            ->get();

        return InterestResource::collection($interests);
    }
}

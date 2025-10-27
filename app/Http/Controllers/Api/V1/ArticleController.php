<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Appetiser\Auth\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ArticleController extends Controller
{
    public function __invoke(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $role = $user->accountable_type;

        $subscription = false;

        $perPage = $request->perPage();
        $page = max((int) $request->get('page', 1), 1);

        $query = QueryBuilder::for(Article::class)
            ->allowedFilters([
                AllowedFilter::scope('category')->ignore(null),
            ])
            ->where('user_type', $role)
            ->where('access_level', $subscription ? 'premium' : 'free')
            ->with(['category'])
            ->defaultSort('-created_at');

        $total = (clone $query)->toBase()->getCountForPagination();

        $articles = $query
            ->limit($request->limit)
            ->offset($request->offset)
            ->get();

        $paginator = new LengthAwarePaginator(
            $articles,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return ArticleResource::collection($paginator);
    }
}

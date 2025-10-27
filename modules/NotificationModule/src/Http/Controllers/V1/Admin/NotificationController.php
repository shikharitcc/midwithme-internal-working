<?php

namespace Appetiser\Notification\Http\Controllers\V1\Admin;

use App\Http\Controllers\Controller;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Appetiser\Notification\Models\Notification;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): AnonymousResourceCollection
    {
        $notifications = QueryBuilder::for(Notification::class)
            ->allowedFilters([
                AllowedFilter::scope('read'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week'),
                AllowedFilter::scope('date_between'),
            ])
            ->allowedIncludes(['notifiable.avatar', 'actor.avatar'])
            ->latest()
            ->paginate(request()->perPage());

        return NotificationResource::collection($notifications);
    }
}

<?php

namespace Appetiser\Notification\Http\Controllers\V1;

use App\Events\ReadAllNotification;
use App\Http\Controllers\Controller;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Appetiser\Notification\Http\Requests\NotificationRequest;
use Appetiser\Notification\Http\Requests\ReadNotificationRequest;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Appetiser\Notification\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        /** @var User */
        $user = auth()->user();

        $notifications = QueryBuilder::for(Notification::for($user))
            ->allowedFilters([
                AllowedFilter::scope('read'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week'),
                AllowedFilter::scope('date_between'),
            ])
            ->allowedIncludes(['notifiable.avatar'])
            ->with('actor.avatar', 'subject')
            ->whereHasActor()
            ->whereHasSubject()
            ->latest()
            ->paginate(request()->perPage());

        return NotificationResource::collection($notifications);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(NotificationRequest $request)
    {
        /** @var User */
        $user = auth()->user();

        /** @var Notification */
        $notification = $user->notifications()->find($request->notification_id);

        if ($notification) {
            $notification->markAsRead();
        }

        return response()->noContent();
    }

    public function read(ReadNotificationRequest $request): UserResource
    {
        /** @var User $user */
        $user = auth()->user();

        $user = $user->load(['notifications' => function ($query) use ($request) {
            $query->whereIn('id', $request->validated('notification_ids'));
        }]);

        DB::transaction(function () use ($request, $user) {
            $user->notifications
                ->each(function ($query) {
                    $query->markAsRead();
                });

            event(new ReadAllNotification($user, $request->validated('notification_ids')));
        });

        $user = $user->load('unreadNotifications');

        $user->append('unread_notification_count');

        $user->updated_notifications = $user->notifications;

        return UserResource::make($user);
    }

    public function readAll(): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();

        DB::transaction(function () use ($user) {
            $unreadNotifications = $user->unreadNotifications;

            $user->unreadNotifications->each(function (DatabaseNotification $notification) {
                $notification->markAsRead();
            });

            event(new ReadAllNotification($user, $unreadNotifications->pluck('id')->toArray()));
        });

        return $this->respondWithEmptyData();
    }
}

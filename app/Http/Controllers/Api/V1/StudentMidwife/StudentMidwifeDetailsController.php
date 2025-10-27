<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Spatie\QueryBuilder\QueryBuilder;

class StudentMidwifeDetailsController extends Controller
{
    public function index(): UserResource
    {
        $authUser = auth()->user();

        $user = QueryBuilder::for(User::class)
            ->allowedIncludes([
                'avatar',
                'userInterests.interest',
                'accountable.studentMidwifeHospitals.hospital',
                'accountable.location',
            ])
            ->with(['unreadNotifications', 'subscriptions'])
            ->find($authUser->id);

        $user->append('unread_notification_count');
        $user->append('unread_messages_count');

        return UserResource::make($user);
    }
}

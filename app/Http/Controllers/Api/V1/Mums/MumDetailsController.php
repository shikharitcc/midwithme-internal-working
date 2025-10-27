<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

class MumDetailsController extends Controller
{
    public function index(Request $request): UserResource
    {
        $authUser = auth()->user();

        $user = QueryBuilder::for(User::class)
            ->allowedIncludes([
                'avatar',
                'userInterests.interest',
                'accountable.currentMumPregnancy.birthHospital',
                'accountable.currentMumPregnancy.homeBirthAffiliatedHospital',
                'accountable.location',
                'accountable.mumPairRequest',
                AllowedInclude::callback('accountable.mumPairRequest.studentMidwife', function ($query) {
                    $query->with('location');
                    $query->with('account.avatar');
                }),
            ])
            ->with('unreadNotifications')
            ->with('accountable.mumPairRequests')
            ->find($authUser->id);

        $user->append('unread_notification_count');
        $user->append('unread_messages_count');

        return UserResource::make($user);
    }
}

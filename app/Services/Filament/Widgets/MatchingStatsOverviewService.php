<?php

namespace App\Services\Filament\Widgets;

use App\Models\Mum;
use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use Appetiser\Chat\Models\ChannelRequest;
use Appetiser\Payment\Enums\StripeAccountStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MatchingStatsOverviewService
{
    public function getPairedConnectionsCount(?int $days = null): int
    {
        $query = MumPairRequest::query()
            ->whereIsAccepted();

        if (!is_null($days)) {
            $query->where('created_at', '>=', Carbon::now()->subDays($days));
        }

        return $query->get()->count();
    }
    public function getStudentMidwivesPairedCount(?int $days = null): int
    {
        $query = MumPairRequest::query()
            ->leftJoin('users', 'users.accountable_id', 'mum_pair_requests.student_midwife_id')
            ->where('users.accountable_type', (new StudentMidwife())->getMorphClass());
            
        if (!is_null($days)) {
            $query->where('mum_pair_requests.created_at', '>=', Carbon::now()->subDays($days));
        }

        return $query->distinct('users.id')
            ->whereIsAccepted()
            ->get()
            ->count();
    }
    public function getSubscriptionsCount(?int $days = null): int
    {
        $query = DB::table('subscriptions')->where('stripe_status', StripeAccountStatus::ACTIVE);
        
        if (!is_null($days)) {
            $query->where('created_at', '>=', Carbon::now()->subDays($days));
        }

        return $query->get()->count();
    }
}
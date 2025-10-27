<?php

namespace App\Filament\Widgets;

use App\Models\Mum;
use App\Models\StudentMidwife;
use App\Models\UserActivityLog;
use Appetiser\Admin\Filament\Widgets\StatsContainer;
use Appetiser\Admin\Filament\Widgets\StatsWidget;
use Appetiser\Auth\Models\User;

class EngagementRateStatsOverview extends StatsContainer
{
    public ?string $title = 'Engagement Rate';
    public int $columns = 2;
    protected int | string | array $columnSpan = 'full';


    protected function getStats(): array
    {
        $activeMumsPast7Days = UserActivityLog::query()
            ->join('users', 'users.id', 'user_activity_logs.accountable_id')
            ->where('user_activity_logs.accountable_type', (new User())->getMorphClass())
            ->where('users.accountable_type', (new Mum())->getMorphClass())
            ->whereDate('user_activity_logs.created_at', '>=', now()->subDays(7)->startOfDay())
            ->distinct('users.id')
            ->get()
            ->count();

        $activeStudentMidwivesPast7Days = UserActivityLog::query()
            ->join('users', 'users.id', 'user_activity_logs.accountable_id')
            ->where('user_activity_logs.accountable_type', (new User())->getMorphClass())
            ->where('users.accountable_type', (new StudentMidwife())->getMorphClass())
            ->whereDate('user_activity_logs.created_at', '>=', now()->subDays(7)->startOfDay())
            ->distinct('users.id')
            ->get()
            ->count();

            return [
                [
                    'class' => StatsWidget::class,
                    'props' => [
                        'title' => 'Active Mums-to-be in past 7 days',
                        'value' => $activeMumsPast7Days,
                    ]
                ],
                [
                    'class' => StatsWidget::class,
                    'props' => [
                        'title' => 'Active Student Midwives in past 7 days',
                        'value' => $activeStudentMidwivesPast7Days,
                    ],
                ],
            ];

    }
}


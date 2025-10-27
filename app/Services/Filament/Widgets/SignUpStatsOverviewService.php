<?php

namespace App\Services\Filament\Widgets;

use App\Models\Mum;
use App\Models\StudentMidwife;
use Carbon\Carbon;

class SignUpStatsOverviewService
{
    public function getTotalStudentMidwivesCount(?int $days = null): int
    {
        $query = StudentMidwife::query();
    
        if (!is_null($days)) {
            $query->where('created_at', '>=', Carbon::now()->subDays($days));
        }
    
        return $query->get()->count();
    }

    public function getTotalMumsCount(?int $days = null): int
    {
        $query = Mum::query();
    
        if (!is_null($days)) {
            $query->where('created_at', '>=', Carbon::now()->subDays($days));
        }
    
        return $query->get()->count();
    }

    public function getTotalStudentMidwivesOnboardedCount(): int
    {
        return StudentMidwife::query()
                ->whereNotNull('completed_at')
                ->get()->count();
    }

    public function getTotalMumsOnboardedCount(): int
    {
        return Mum::query()
                ->whereNotNull('completed_at')
                ->get()->count();
    }

    public function calculatePercentage(int $value, int $totalValue): float
    {
        if ($totalValue === 0) {
            return 0;
        }

        return round($value / $totalValue * 100);
    }
}
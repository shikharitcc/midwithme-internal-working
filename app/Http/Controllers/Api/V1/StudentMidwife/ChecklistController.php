<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrimesterResource;
use App\Models\Mum;
use App\Models\Trimester;

class ChecklistController extends Controller
{
    public function mumChecklist(Mum $mum, $trimester)
    {
        abort_if(! $mum->is_checklist_shared, 401, 'Mum doesn\'t want to share her checklist.');
        $trimester = Trimester::with(['weeks' => function ($query) use ($mum) {
            $query->whereHas('checklists')->with(['checklists' => function ($query) use ($mum) {
                $query->with(['mums' => function ($query) use ($mum) {
                    $query->where('mum_id', $mum->id);
                }]);
            }])
                ->withCount(['checklists as completed_checklist' => function ($query) use ($mum) {
                    $query->whereHas('mums', function ($query) use ($mum) {
                        $query->where('mum_id', $mum->id)
                            ->whereNotNull('done_at');
                    });
                }])
                ->withCount(['checklists as total_checklist'])
                ->orderBy('week_no', 'asc');
        }])->where('trimester_no', $trimester)->first();

        return TrimesterResource::make($trimester);
    }
}

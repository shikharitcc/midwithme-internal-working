<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShareChecklistRequest;
use App\Http\Requests\UpdateChecklistStatusRequest;
use App\Http\Resources\ChecklistResource;
use App\Http\Resources\MumChecklistResource;
use App\Http\Resources\TrimesterResource;
use App\Models\Checklist;
use App\Models\Mum;
use App\Models\Traits\Mum\InteractsWithChecklistWeekly;
use App\Models\Trimester;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\Gate;

class ChecklistController extends Controller
{
    use InteractsWithChecklistWeekly;

    public function listPerWeek(int $week = 0)
    {
        $mum = Mum::find(auth()->user()->accountable_id);
        $checklists = $this->getChecklistWeekly($mum, $week);

        return ChecklistResource::collection($checklists->get())
            ->additional([
                'meta' => [
                    'total' => $checklists->count(),
                    'done' => $checklists->wherePivot('done_at', '<>', null)->count(),
                ],
            ]);
    }

    public function listPerTrimester($trimester)
    {
        $trimester = Trimester::with(['weeks' => function ($query) {
            $query->whereHas('checklists')->with(['checklists' => function ($query) {
                $query->with(['mums' => function ($query) {
                    $query->where('mum_id', auth()->user()->accountable_id);
                }]);
            }])
                ->withCount(['checklists as completed_checklist' => function ($query) {
                    $query->whereHas('mums', function ($query) {
                        $query->where('mum_id', auth()->user()->accountable_id)
                            ->whereNotNull('done_at');
                    });
                }])
                ->withCount(['checklists as total_checklist'])
                ->orderBy('week_no', 'asc');
        }])->where('trimester_no', $trimester)->first();

        return TrimesterResource::make($trimester);
    }

    public function changeStatus(UpdateChecklistStatusRequest $request, Checklist $checklist): MumChecklistResource
    {
        /** @var User $user */
        $user = $request->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        $mumChecklist = $mum->mumChecklists()->where('checklist_id', $checklist->id)->first();

        Gate::authorize('setDone', [$mumChecklist, $request->validated('done')]);

        $mum->updateChecklist($mumChecklist, $request->validated('done'));

        return MumChecklistResource::make($mumChecklist);
    }

    public function shareChecklist(ShareChecklistRequest $request): UserResource
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        Gate::authorize('shareChecklist', [$mum, $request->validated('share')]);

        $mum->shareChecklist($request->validated('share'));

        return UserResource::make($user->load('accountable'));
    }
}

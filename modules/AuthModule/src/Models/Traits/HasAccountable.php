<?php

namespace Appetiser\Auth\Models\Traits;

use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Auth\Enums\Role;
use Illuminate\Database\Eloquent\Relations\MorphTo;

trait HasAccountable
{
    public function accountable(): MorphTo
    {
        return $this->morphTo();
    }

    public function generateAccountable(string $type): Mum|StudentMidwife
    {
        switch ($type) {
            case Role::MUM:
                $accountable = new Mum;
                break;

            case Role::STUDENT_MIDWIFE:
                $accountable = new StudentMidwife;
                break;

            default:
                abort(403, 'Invalid user type.');
                break;
        }

        $accountable->save();

        return $accountable;
    }

    public function profileCompleted()
    {
        $this->accountable()->update([
            'completed_at' => now(),
        ]);
    }

    public function isStudentMidwife(): bool
    {
        return $this->accountable_type === (new StudentMidwife)->getMorphClass();
    }

    public function isMum(): bool
    {
        return $this->accountable_type === (new Mum)->getMorphClass();
    }

    public function getAccountableTypeFormattedAttribute(): string
    {
        if ($this->isMum()) {
            return 'Mum';
        }

        return 'Student Midwife';
    }
}

<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\DB;

trait CanBeOnboarded
{
    public function updateOnboardingFlag(mixed $dbField): void
    {
        DB::transaction(function () use ($dbField) {
            $this->{$dbField} = true;
            $this->save();
        });
    }

    public function setTutorialNavigation(bool $isDone = false): void
    {
        DB::transaction(function () use ($isDone) {
            $this->update([
                'is_tutorial_navigation_done' => $isDone
            ]);
        });
    }
}
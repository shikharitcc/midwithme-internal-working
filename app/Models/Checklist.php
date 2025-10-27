<?php

namespace App\Models;

use App\Observers\ChecklistObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Checklist extends Model
{
    use HasFactory;

    protected $fillable = ['week_id', 'to_do'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::observe(ChecklistObserver::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function mums(): BelongsToMany
    {
        return $this->belongsToMany(Mum::class, 'mum_checklists')
            ->withPivot('done_at')
            ->using(MumChecklist::class);
    }

    public function week(): BelongsTo
    {
        return $this->belongsTo(Week::class);
    }
}

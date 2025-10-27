<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property Mum $mum
 */
class MumChecklist extends Pivot
{
    use HasFactory;

    protected $table = 'mum_checklists';

    protected $fillable = ['mum_id', 'checklist_id', 'done_at'];

    protected $casts = [
        'done_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function mum(): BelongsTo
    {
        return $this->belongsTo(Mum::class);
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(Checklist::class);
    }

    public function isDone(): bool
    {
        return filled($this->done_at);
    }
}

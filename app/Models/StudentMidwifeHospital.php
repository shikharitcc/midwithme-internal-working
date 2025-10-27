<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMidwifeHospital extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function studentMidwife(): BelongsTo
    {
        return $this->belongsTo(StudentMidwife::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
}

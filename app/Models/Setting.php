<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $casts = [
        'payload' => 'json',
    ];

    public $timestamps = true;

    protected $fillable = [
        'group',
        'name',
        'payload',
    ];

    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group);
    }
}

<?php

namespace Appetiser\Blocking\Models;

use Appetiser\Blocking\Factories\BlockedFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blocked extends Model
{
    use HasFactory;

    protected $table = 'blocked';

    protected $guarded = [];

    protected static function newFactory(): BlockedFactory
    {
        return BlockedFactory::new();
    }

    public function blocked()
    {
        return $this->morphTo('blocked');
    }

    public function blocker()
    {
        return $this->morphTo('blocker');
    }
}

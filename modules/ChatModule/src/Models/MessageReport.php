<?php
namespace Appetiser\Chat\Models;

use Illuminate\Database\Eloquent\Model;

class MessageReport extends Model
{
    protected $table = 'message_reports';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'channel_id';

}

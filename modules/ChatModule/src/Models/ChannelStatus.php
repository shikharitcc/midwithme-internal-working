<?php

namespace Appetiser\Chat\Models;

use App\Enums\ChatChannelStatusType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChannelStatus extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'chat_channel_statuses';

    public function isActive(): bool
    {
        return $this->status === ChatChannelStatusType::ACTIVE;
    }

    public function isDisabled(): bool
    {
        return $this->status === ChatChannelStatusType::DISABLED;
    }

    public function getFormattedStatusAttribute(): string
    {
        return ChatChannelStatusType::getDescription($this->status);
    }
}

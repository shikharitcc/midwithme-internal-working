<?php

namespace App\Services\Filament\Widgets;

use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Chat\Models\ChannelRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FirstInteractionStatsOverviewService
{
    public function getMumsFirstMessageCount(?bool $percentage = false): int
    {
        $totalMums = Mum::count();

        if ($totalMums === 0 && $percentage) {
            return 0;
        }
        
        $count = ChannelRequest::query()
            ->leftJoin('chat_members as recipient_chat_members', 'chat_channel_request.recipient_id', 'recipient_chat_members.id')
            ->leftJoin('chat_members as sender_chat_members', 'chat_channel_request.sender_id', 'sender_chat_members.id')
            ->join('users as recipient_users', 'recipient_chat_members.model_id', 'recipient_users.id')
            ->join('users as sender_users', 'sender_chat_members.model_id', 'sender_users.id')
            ->where('sender_users.accountable_type', (new Mum())->getMorphClass())
            ->distinct('sender_users.id')
            ->get()
            ->count();


        // if we are not getting the total, return the count
        if (!$percentage) return $count;

        

        return (int)(($count / $totalMums) * 100);
    }

    public function getStudentMidwivesFirstResponseCount(?bool $percentage = false): int
    {
        $totalMumSenders = $this->getMumsFirstMessageCount();

        if ($totalMumSenders === 0 && $percentage) {
            return 0;
        }
    
        $acceptedStudentMidwives = ChannelRequest::query()
        ->leftJoin('chat_members as recipient_chat_members', 'chat_channel_request.recipient_id', 'recipient_chat_members.id')
        ->leftJoin('chat_members as sender_chat_members', 'chat_channel_request.sender_id', 'sender_chat_members.id')
        ->join('users as recipient_users', 'recipient_chat_members.model_id', 'recipient_users.id')
        ->join('users as sender_users', 'sender_chat_members.model_id', 'sender_users.id')
        ->where('recipient_users.accountable_type', (new StudentMidwife())->getMorphClass())
        ->distinct('recipient_users.id')
        ->whereNotNull('accepted_at')
        ->get()
        ->count();
        
        if (!$percentage) return $acceptedStudentMidwives;
    
        return (int)(($acceptedStudentMidwives / $totalMumSenders) * 100);
    }
    
    public function getStudentMidwivesAverageResponse(): string
    {
        $averageResponseSeconds = DB::table('chat_channel_request')
            ->join('chat_channels', 'chat_channels.id', '=', 'chat_channel_request.channel_id')
            ->whereNotNull('chat_channel_request.accepted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, chat_channels.created_at, chat_channel_request.accepted_at)) as avg_response_seconds')
            ->value('avg_response_seconds');
        
        $averageResponse = 'NA';

        if ($averageResponseSeconds) {
            $now = Carbon::now();
            $responseTime = $now->copy()->addSeconds($averageResponseSeconds);
        
            $diffInMinutes = $now->diffInMinutes($responseTime);
            $diffInHours = $now->diffInHours($responseTime);
            $diffInDays = $now->diffInDays($responseTime);
        
            if ($diffInMinutes < 60) {
                // Less than 1 hour, show minutes
                $averageResponse = "{$diffInMinutes} minute" . ($diffInMinutes !== 1 ? 's' : '');
            } elseif ($diffInHours < 24) {
                // Less than 1 day, show hours
                $averageResponse = "{$diffInHours} hour" . ($diffInHours !== 1 ? 's' : '');
            } else {
                // 1 day or more, show days
                $averageResponse = "{$diffInDays} day" . ($diffInDays !== 1 ? 's' : '');
            }
        }

        return $averageResponse;
    }
}
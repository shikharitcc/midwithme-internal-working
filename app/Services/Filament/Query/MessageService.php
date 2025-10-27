<?php

namespace App\Services\Filament\Widgets;

use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Chat\Models\ChannelRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MessageService
{
    public static function getData() 
    {
        $page = request()->get('page', 1);
        $perPage = request()->get('perPage', 20);

        return DB::query(DB::raw("(
            WITH mum_messages AS (
                SELECT 
                    cm.channel_id,
                    u.id AS mum_user_id,
                    u.first_name AS mum_first_name,
                    u.last_name AS mum_last_name,
                    MIN(m.created_at) AS first_message_date,
                    MAX(m.created_at) AS last_message_date
                FROM chat_messages m
                INNER JOIN chat_members cm ON cm.id = m.sender_id
                INNER JOIN users u ON u.id = cm.model_id AND cm.model_type = 'user'
                WHERE u.accountable_type = 'mum'
                GROUP BY cm.channel_id, u.id, u.first_name, u.last_name
            ),
            midwife_messages AS (
                SELECT 
                    cm.channel_id,
                    u.id AS midwife_user_id,
                    u.first_name AS midwife_first_name,
                    u.last_name AS midwife_last_name,
                    MAX(m.created_at) AS last_response_date
                FROM chat_messages m
                INNER JOIN chat_members cm ON cm.id = m.sender_id
                INNER JOIN users u ON u.id = cm.model_id AND cm.model_type = 'user'
                WHERE u.accountable_type = 'student_midwife'
                GROUP BY cm.channel_id, u.id, u.first_name, u.last_name
            ),
            midwife_per_channel AS (
                SELECT 
                    channel_id, 
                    midwife_user_id, 
                    midwife_first_name, 
                    midwife_last_name, 
                    last_response_date
                FROM (
                    SELECT 
                        mm.*,
                        ROW_NUMBER() OVER (PARTITION BY mm.channel_id ORDER BY mm.last_response_date DESC) AS rn
                    FROM midwife_messages mm
                ) ranked
                WHERE rn = 1
            )
            SELECT 
                mm.channel_id,
                mm.mum_user_id AS mum_id,
                CONCAT(mm.mum_first_name, ' ', mm.mum_last_name) AS `Mum-to-be`,
                DATE_FORMAT(mm.first_message_date, '%M %d, %Y') AS `First Message Date`,
                DATE_FORMAT(mm.last_message_date, '%M %d, %Y') AS `Last Message Date`,
                mw.midwife_user_id AS midwife_id,
                CONCAT(mw.midwife_first_name, ' ', mw.midwife_last_name) AS `Student Midwife`,
                IFNULL(DATE_FORMAT(mw.last_response_date, '%M %d, %Y'), 'NA') AS `Last Response Date`
            FROM mum_messages mm
            LEFT JOIN midwife_per_channel mw ON mw.channel_id = mm.channel_id
            ORDER BY mm.first_message_date DESC
        ) as report"));
        // Count total records for pagination
        // $total = $query->count();
    
        // $results = $query
        //     ->offset(($page - 1) * $perPage)
        //     ->limit($perPage)
        //     ->get();
    
        // return new LengthAwarePaginator($results, $total, $perPage, $page, [
        //     'path' => request()->url(),
        //     'query' => request()->query(),
        // ]);
    }
}
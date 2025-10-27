<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE VIEW message_reports 

            AS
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
            midwife_candidates AS (
                SELECT 
                    cr.channel_id,
                    cr.recipient_id AS midwife_user_id
                FROM chat_channel_request cr
                -- only valid if request has been made
                UNION
                SELECT DISTINCT
                    cm.channel_id,
                    u.id AS midwife_user_id
                FROM chat_members cm
                INNER JOIN users u ON u.id = cm.model_id AND cm.model_type = 'user'
                WHERE u.accountable_type = 'student_midwife'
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
                    mc.channel_id,
                    u.id AS midwife_user_id,
                    u.first_name AS midwife_first_name,
                    u.last_name AS midwife_last_name,
                    mm.last_response_date
                FROM midwife_candidates mc
                LEFT JOIN users u ON u.id = mc.midwife_user_id
                LEFT JOIN midwife_messages mm 
                    ON mm.channel_id = mc.channel_id 
                    AND mm.midwife_user_id = mc.midwife_user_id
                WHERE u.accountable_type = 'student_midwife'
            )
            SELECT 
                mm.channel_id,
                mm.mum_user_id AS mum_id,
                CONCAT(mm.mum_first_name, ' ', mm.mum_last_name) AS `mum_to_be`,
                mm.first_message_date AS `first_message_date`,
                mm.last_message_date AS `last_message_date`,
                mw.midwife_user_id AS midwife_id,
                CONCAT(mw.midwife_first_name, ' ', mw.midwife_last_name) AS `student_midwife`,
                mw.last_response_date AS `last_response_date`
            FROM mum_messages mm
            LEFT JOIN midwife_per_channel mw ON mw.channel_id = mm.channel_id
            ORDER BY mm.first_message_date DESC
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};

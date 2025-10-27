<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class NotificationSettingCode extends Enum
{
    const MUM_NEW_MESSAGES_FROM_NEW_CONNECTIONS = 'mum_new_messages_from_new_connections';

    const MUM_NEW_MESSAGES_FROM_EXISTING_CONNECTIONS = 'mum_new_messages_from_existing_connections';

    const MUM_PAIR_REQUEST_UPDATES = 'mum_pair_request_updates';

    const STUDENT_MIDWIFE_CONNECTION_REQUESTS_FROM_MUMS_TO_BE = 'student_midwife_connection_requests_from_mums_to_be';

    const STUDENT_MIDWIFE_REPLIES_FROM_EXISTING_CONNECTIONS = 'student_midwife_replies_from_existing_connections';

    const STUDENT_MIDWIFE_PAIR_REQUESTS = 'student_midwife_pair_requests';

    const STUDENT_MIDWIFE_PAIRED_MUMS_TO_BE_PREGNANCY_CHECKLIST_UPDATES = 'student_midwife_paired_mums_to_be_pregnancy_checklist_updates';
}

<?php

namespace Appetiser\Media\Enums;

use BenSampo\Enum\Enum;

final class MediaCollectionType extends Enum
{
    const UNASSIGNED = 'unassigned';

    const AVATAR = 'avatar';

    const ATTACHMENT = 'attachment';

    const HELP_CENTRE = 'help_centre';

    const CONTACT_SUBMISSION = 'contact_submission';

    const ARTICLE_THUMBNAIL = 'article_thumbnail';
}

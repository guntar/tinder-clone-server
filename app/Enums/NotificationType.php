<?php

namespace App\Enums;

use App\Traits\EnumOptions;
use App\Traits\EnumValues;

enum NotificationType : string
{
    use EnumOptions;
    use EnumValues;

    case LIKE_THRESHOLD = 'likes_threshold';
}
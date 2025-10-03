<?php

namespace App\Enums;

use App\Traits\EnumOptions;
use App\Traits\EnumValues;

enum ActionType : string
{
    use EnumOptions;
    use EnumValues;

    case LIKE = 'like';
    case PASS = 'pass';
}
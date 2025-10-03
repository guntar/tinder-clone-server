<?php

namespace App\Enums;

use App\Traits\EnumOptions;
use App\Traits\EnumValues;

enum Gender : string
{
    use EnumOptions;
    use EnumValues;

    case MALE = 'male';
    case FEMALE = 'female';
}
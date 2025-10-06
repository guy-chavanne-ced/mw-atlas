<?php

namespace App\Enum;

enum ErrorSourceEnum: string
{
    case CONSOLE_ERROR = 'Console Error';
    case CONSOLE_EXCEPTION = 'Console Exception';
    case KERNEL_EXCEPTION = 'Kernel Exception';
    case AILLEURS_BUSINESS = 'Ailleurs Business';
}

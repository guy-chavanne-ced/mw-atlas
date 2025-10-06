<?php

namespace App\Enum\Learning360;

enum StatusEnum: string
{
    case CREATION_NEEDED = 'creation needed';
    case UPDATE_NEEDED = 'update needed';
    case NOTHING_TO_DO = 'nothing to do';
}

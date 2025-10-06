<?php

namespace App\Enum;

enum UserRoleEnum: string
{
    case ROLE_ADMIN = 'ROLE_ADMIN';
    case ROLE_FRONT_HP_ANOMALIES = 'ROLE_FRONT_HP_ANOMALIES';
    case ROLE_API = 'ROLE_API';
}

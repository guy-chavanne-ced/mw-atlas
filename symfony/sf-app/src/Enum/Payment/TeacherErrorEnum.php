<?php

namespace App\Enum\Payment;

enum TeacherErrorEnum: string
{
    case SOCIAL_SECURITY_NUMBER_INVALID = 'payment.teacher.error.social_security_number_invalid';
}

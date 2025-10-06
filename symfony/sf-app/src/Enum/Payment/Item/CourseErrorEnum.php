<?php

namespace App\Enum\Payment\Item;

enum CourseErrorEnum: string
{
    case WITHOUT_CONTRACT = 'payment.item.error.course.without_contract';
    case WITH_MANY_CONTRACTS = 'payment.item.error.course.with_many_contracts';
    case WITHOUT_GROUP = 'payment.item.error.course.without_group';
    case WITH_MANY_GROUPS = 'payment.item.error.course.with_many_groups';
    case WITHOUT_TEACHER = 'payment.item.error.course.without_teacher';
    case WITH_MANY_TEACHERS = 'payment.item.error.course.with_many_teachers';
    case WITHOUT_ACTIVITY = 'payment.item.error.course.without_activity';
}

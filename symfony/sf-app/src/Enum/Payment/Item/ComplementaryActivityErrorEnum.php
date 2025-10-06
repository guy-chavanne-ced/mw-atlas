<?php

namespace App\Enum\Payment\Item;

enum ComplementaryActivityErrorEnum: string
{
    case WITHOUT_GROUP = 'payment.item.error.complementary_activity.without_group';
    case WITH_GROUP_AND_INVALID_CONTRACT = 'payment.item.error.complementary_activity.with_group_and_invalid_contract';
}

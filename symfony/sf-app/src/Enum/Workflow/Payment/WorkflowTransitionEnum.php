<?php

namespace App\Enum\Workflow\Payment;

enum WorkflowTransitionEnum: string
{
    case SEND_TO_PAYROLL = 'send_to_payroll';
    case CANCEL_ALL_SHIPMENTS = 'cancel_all_shipments';
}

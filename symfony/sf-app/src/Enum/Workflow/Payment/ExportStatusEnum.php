<?php

namespace App\Enum\Workflow\Payment;

enum ExportStatusEnum: string
{
    case IN_QUALIFYING_PROCESS = 'payment.export.status.in_qualifying_process';
    case WAITING_FOR_PROCESSING_BY_PAYROLL = 'payment.export.status.waiting_for_processing_by_payroll';
}

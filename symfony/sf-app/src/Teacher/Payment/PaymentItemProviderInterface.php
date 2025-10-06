<?php

namespace App\Teacher\Payment;

use App\Entity\AccountingEstablishment;
use App\Entity\PaymentPeriod;
use App\Entity\Teacher;
use App\Teacher\Payment\Model\PaymentDataModel;
use Symfony\Component\Security\Core\User\UserInterface;

interface PaymentItemProviderInterface
{
    public function addPaymentItems(
        UserInterface $user,
        PaymentDataModel $paymentData,
        AccountingEstablishment $accountingEstablishment,
        PaymentPeriod $paymentPeriod,
        ?Teacher $teacher,
    ): void;
}

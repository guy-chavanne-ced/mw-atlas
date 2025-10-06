<?php

namespace App\Teacher\Payment;

use App\Entity\PaymentExport;
use App\Entity\Teacher;
use Symfony\Component\Security\Core\User\UserInterface;

interface PaymentItemUpdaterInterface
{
    public function reset(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): void;
}

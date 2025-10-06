<?php

namespace App\Teacher\Payment\Updater;

use App\Entity\PaymentExport;
use App\Entity\Teacher;
use App\Repository\PaymentItemComplementaryActivityRepository;
use App\Teacher\Payment\PaymentItemUpdaterInterface;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class PaymentItemComplementaryActivityUpdater implements PaymentItemUpdaterInterface
{
    public function __construct(
        private PaymentItemComplementaryActivityRepository $paymentItemComplementaryActivityRepository,
    ) {
    }

    public function reset(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): void {
        $listPaymentItemComplementaryActivity = $this
            ->paymentItemComplementaryActivityRepository
            ->getListByUserAndPaymentExportAndTeacher(
                $user,
                $paymentExport,
                $teacher
            );

        foreach ($listPaymentItemComplementaryActivity as $paymentItemComplementaryActivity) {
            $paymentItemComplementaryActivity->setPaymentItemStatus(null);
        }
    }
}

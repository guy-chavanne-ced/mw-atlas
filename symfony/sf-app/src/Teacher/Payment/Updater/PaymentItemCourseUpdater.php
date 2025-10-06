<?php

namespace App\Teacher\Payment\Updater;

use App\Entity\PaymentExport;
use App\Entity\Teacher;
use App\Repository\PaymentItemCourseRepository;
use App\Teacher\Payment\PaymentItemUpdaterInterface;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class PaymentItemCourseUpdater implements PaymentItemUpdaterInterface
{
    public function __construct(
        private PaymentItemCourseRepository $paymentItemCourseRepository,
    ) {
    }

    public function reset(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): void {
        $listPaymentItemCourse = $this
            ->paymentItemCourseRepository
            ->getListByUserAndPaymentExportAndTeacher(
                $user,
                $paymentExport,
                $teacher
            );

        foreach ($listPaymentItemCourse as $paymentItemCourse) {
            $paymentItemCourse->setPaymentItemStatus(null);
        }
    }
}

<?php

namespace App\Teacher\Payment\Updater;

use App\Entity\PaymentExport;
use App\Entity\Teacher;
use App\Teacher\Payment\PaymentItemUpdaterInterface;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class PaymentItemUpdater implements PaymentItemUpdaterInterface
{
    public function __construct(
        /** @var PaymentItemUpdaterInterface[] $updaters */
        private iterable $updaters,
    ) {
    }

    public function reset(
        UserInterface $user,
        PaymentExport $paymentExport,
        Teacher $teacher,
    ): void {
        foreach ($this->updaters as $updater) {
            $updater->reset($user, $paymentExport, $teacher);
        }
    }
}

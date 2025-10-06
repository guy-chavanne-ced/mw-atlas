<?php

namespace App\Teacher\Payment\Model;

use App\Validator\SocialSecurityNumber;

class TeacherModel
{
    public function __construct(
        private readonly int $id,
        private readonly string $lastName,
        private readonly string $firstName,
        #[SocialSecurityNumber]
        private readonly ?string $socialSecurityNumber,
        private readonly PaymentItemContainerModel $paymentItemContainer,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getSocialSecurityNumber(): ?string
    {
        return $this->socialSecurityNumber;
    }

    public function getPaymentItemContainer(): PaymentItemContainerModel
    {
        return $this->paymentItemContainer;
    }
}

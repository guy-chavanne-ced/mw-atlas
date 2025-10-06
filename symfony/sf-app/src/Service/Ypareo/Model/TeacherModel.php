<?php

namespace App\Service\Ypareo\Model;

class TeacherModel
{
    public function __construct(
        private readonly string $igorUid,
        private readonly string $ypareoUid,
        private readonly string $socialSecurityNumber,
        private readonly ?string $name = null,
        private readonly ?string $birthName = null,
        private readonly ?string $firstName = null,
        private readonly ?string $civility = null,
        private readonly ?string $birthDate = null,
    ) {
    }

    public function getIgorUid(): string
    {
        return $this->igorUid;
    }

    public function getYpareoUid(): string
    {
        return $this->ypareoUid;
    }

    public function getSocialSecurityNumber(): string
    {
        return $this->socialSecurityNumber;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getBirthName(): ?string
    {
        return $this->birthName;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function getCivility(): ?string
    {
        return $this->civility;
    }

    public function getBirthDate(): ?string
    {
        return $this->birthDate;
    }
}

<?php

namespace App\Teacher\Payment\Model;

class ActionProductionModel
{
    public function __construct(
        private readonly int $id,
        private readonly string $code,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }
}

<?php

namespace App\Teacher\Payment\Model;

use App\Enum\Payment\ErrorTypeEnum;

readonly class ErrorTypeModel
{
    public function __construct(
        private ErrorTypeEnum $errorType,
        private string $label,
    ) {
    }

    public function getErrorType(): ErrorTypeEnum
    {
        return $this->errorType;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}

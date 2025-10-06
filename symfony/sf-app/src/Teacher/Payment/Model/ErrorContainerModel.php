<?php

namespace App\Teacher\Payment\Model;

use App\Enum\Payment\Item\ComplementaryActivityErrorEnum;
use App\Enum\Payment\Item\CourseErrorEnum;
use App\Enum\Payment\TeacherErrorEnum;

class ErrorContainerModel
{
    /** @var ErrorModel[] */
    private array $listError = [];

    public function getListError(): array
    {
        return \array_values($this->listError);
    }

    public function addError(ErrorModel $error): static
    {
        $paymentError = $error->getError()->value;

        if (!isset($this->listError[$paymentError])) {
            $this->listError[$paymentError] = $error;
        }

        return $this;
    }

    public function getError(
        CourseErrorEnum|ComplementaryActivityErrorEnum|TeacherErrorEnum $paymentError
    ): ErrorModel {
        return $this->listError[$paymentError->value];
    }
}

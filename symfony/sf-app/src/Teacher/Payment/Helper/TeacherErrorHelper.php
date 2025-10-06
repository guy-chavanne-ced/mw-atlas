<?php

namespace App\Teacher\Payment\Helper;

use App\Enum\Payment\TeacherErrorEnum;
use App\Teacher\Payment\Model\TeacherModel;
use Symfony\Component\Validator\Validator\ValidatorInterface;

readonly class TeacherErrorHelper
{
    public function __construct(
        private ValidatorInterface $validator,
    ) {
    }

    /**
     * @return TeacherErrorEnum[]
     */
    public function getErrors(TeacherModel $teacher): array
    {
        $errors = [];

        $violations = $this->validator->validate($teacher);

        if ($violations->count() > 0) {
            $errors[] = TeacherErrorEnum::SOCIAL_SECURITY_NUMBER_INVALID;
        }

        return $errors;
    }
}

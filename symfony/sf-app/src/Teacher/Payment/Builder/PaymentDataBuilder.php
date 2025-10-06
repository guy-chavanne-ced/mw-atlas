<?php

namespace App\Teacher\Payment\Builder;

use App\Enum\Payment\ErrorTypeEnum;
use App\Enum\Payment\Item\ComplementaryActivityErrorEnum;
use App\Enum\Payment\Item\CourseErrorEnum;
use App\Enum\Payment\TeacherErrorEnum;
use App\Teacher\Payment\Model\ErrorContainerModel;
use App\Teacher\Payment\Model\ErrorModel;
use App\Teacher\Payment\Model\ErrorTypeModel;
use App\Teacher\Payment\Model\PaymentDataModel;
use App\Teacher\Payment\Model\TeacherContainerModel;
use App\Teacher\Payment\Model\ToQualifyContainerModel;
use Symfony\Contracts\Translation\TranslatorInterface;

class PaymentDataBuilder
{
    public function __construct(
        private readonly TranslatorInterface $translator
    ) {
    }

    public function build(): PaymentDataModel
    {
        $errorContainer = new ErrorContainerModel();

        foreach (CourseErrorEnum::cases() as $courseError) {
            $errorType = match ($courseError) {
                CourseErrorEnum::WITH_MANY_GROUPS,
                CourseErrorEnum::WITH_MANY_TEACHERS,
                CourseErrorEnum::WITHOUT_ACTIVITY,
                CourseErrorEnum::WITHOUT_GROUP,
                CourseErrorEnum::WITHOUT_TEACHER => new ErrorTypeModel(
                    ErrorTypeEnum::PRONOTE_CAMPUS,
                    $this->translator->trans('payment.item.error.type.pronote_campus'),
                ),

                CourseErrorEnum::WITH_MANY_CONTRACTS,
                CourseErrorEnum::WITHOUT_CONTRACT => new ErrorTypeModel(
                    ErrorTypeEnum::YPAREO,
                    $this->translator->trans('payment.item.error.type.ypareo'),
                ),
            };

            $errorContainer->addError(new ErrorModel(
                $courseError,
                $this->translator->trans($courseError->value),
                new TeacherContainerModel(),
                $errorType,
            ));
        }

        foreach (ComplementaryActivityErrorEnum::cases() as $complementaryActivityError) {
            $errorContainer->addError(new ErrorModel(
                $complementaryActivityError,
                $this->translator->trans($complementaryActivityError->value),
                new TeacherContainerModel(),
                new ErrorTypeModel(
                    ErrorTypeEnum::YPAREO,
                    $this->translator->trans('payment.item.error.type.ypareo'),
                ),
            ));
        }

        foreach (TeacherErrorEnum::cases() as $teacherError) {
            $errorContainer->addError(new ErrorModel(
                $teacherError,
                $this->translator->trans($teacherError->value),
                new TeacherContainerModel(),
                new ErrorTypeModel(
                    ErrorTypeEnum::YPAREO,
                    $this->translator->trans('payment.item.error.type.ypareo'),
                ),
            ));
        }

        return new PaymentDataModel($errorContainer, new ToQualifyContainerModel(new TeacherContainerModel()));
    }
}

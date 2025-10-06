<?php

namespace App\Teacher\Payment\Provider;

use App\Entity\AccountingEstablishment;
use App\Entity\PaymentPeriod;
use App\Entity\Teacher;
use App\Enum\Payment\Item\ComplementaryActivityErrorEnum;
use App\Repository\ComplementaryActivityRepository;
use App\Teacher\Payment\Helper\ComplementaryActivityErrorHelper;
use App\Teacher\Payment\Helper\TeacherErrorHelper;
use App\Teacher\Payment\Model\ComplementaryActivityInfoForErrorModel;
use App\Teacher\Payment\Model\ErrorContainerModel;
use App\Teacher\Payment\Model\PaymentDataModel;
use App\Teacher\Payment\Model\PaymentItemComplementaryActivityModel;
use App\Teacher\Payment\Model\PaymentItemContainerModel;
use App\Teacher\Payment\Model\TeacherModel;
use App\Teacher\Payment\Model\ToQualifyContainerModel;
use App\Teacher\Payment\PaymentItemProviderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ComplementaryActivityProvider extends AbstractPaymentItemProvider implements PaymentItemProviderInterface
{
    public function __construct(
        private ComplementaryActivityRepository $complementaryActivityRepository,
        private TranslatorInterface $translator,
        private ComplementaryActivityErrorHelper $complementaryActivityErrorHelper,
        private TeacherErrorHelper $teacherErrorHelper,
    ) {
    }

    public function addPaymentItems(
        UserInterface $user,
        PaymentDataModel $paymentData,
        AccountingEstablishment $accountingEstablishment,
        PaymentPeriod $paymentPeriod,
        ?Teacher $teacher,
    ): void {
        $toQualifyContainer = $paymentData->getToQualifyContainer();
        $errorContainer = $paymentData->getErrorContainer();
        $complementaryActivities = $this->complementaryActivityRepository->getComplementaryActivitiesForPayment(
            $user,
            $accountingEstablishment,
            $paymentPeriod,
            $teacher,
        );

        foreach ($complementaryActivities as $complementaryActivity) {
            $actionProductionCode = null !== $complementaryActivity['action_production_code']
                ? (int) $complementaryActivity['action_production_code']
                : null;
            $contractLineId = null !== $complementaryActivity['complementary_activity_contract_line_id']
                ? (int) $complementaryActivity['complementary_activity_contract_line_id']
                : null;
            $complementaryActivityInfoForError = new ComplementaryActivityInfoForErrorModel(
                actionProductionCode: $actionProductionCode,
                contractLineId: $contractLineId,
            );
            $paymentItemComplementaryActivityErrors = $this->complementaryActivityErrorHelper->getErrors(
                $complementaryActivityInfoForError
            );
            $teacher = new TeacherModel(
                (int) $complementaryActivity['teacher_id'],
                (string) $complementaryActivity['teacher_last_name'],
                (string) $complementaryActivity['teacher_first_name'],
                (string) $complementaryActivity['teacher_social_security_number'],
                new PaymentItemContainerModel()
            );
            $teacherErrors = $this->teacherErrorHelper->getErrors($teacher);
            $complementaryActivityId = (int) $complementaryActivity['complementary_activity_id'];
            $applicationDate = $complementaryActivity['application_date'];
            $paymentItemComplementaryActivityId =
                null !== $complementaryActivity['payment_item_complementary_activity_id']
                    ? (int) $complementaryActivity['payment_item_complementary_activity_id']
                    : null;
            $paymentExportId = null !== $complementaryActivity['payment_export_id']
                ? (int) $complementaryActivity['payment_export_id']
                : null;
            $paymentItemStatusId = null !== $complementaryActivity['payment_item_status_id']
                ? (int) $complementaryActivity['payment_item_status_id']
                : null;
            $regionName = null !== $complementaryActivity['region_name']
                ? (string) $complementaryActivity['region_name']
                : null;
            $brandName = null !== $complementaryActivity['brand_name']
                ? (string) $complementaryActivity['brand_name']
                : null;
            $promotionCode = null !== $complementaryActivity['promotion_code']
                ? (string) $complementaryActivity['promotion_code']
                : null;
            $paymentItemComplementaryActivity = new PaymentItemComplementaryActivityModel(
                complementaryActivityId: $complementaryActivityId,
                accountingEstablishment: (string) $complementaryActivity['accounting_establishment_name'],
                contractNumber: (int) $complementaryActivity['contract_number'],
                standardContract: (string) $complementaryActivity['standard_contract'],
                dateTime: $applicationDate,
                paymentType: $this->translator->trans('payment.item.type.complementary_activity'),
                rate: (float) $complementaryActivity['complementary_activity_rate'],
                quantity: (float) $complementaryActivity['complementary_activity_quantity'],
                activityType: $complementaryActivity['complementary_activity_type'],
                contractLineId: $contractLineId,
                actionProductionCode: $actionProductionCode,
                regionName: $regionName,
                brandName: $brandName,
                promotionCode: $promotionCode,
                paymentItemComplementaryActivityId: $paymentItemComplementaryActivityId,
                paymentExportId: $paymentExportId,
                paymentItemStatusId: $paymentItemStatusId
            );

            if (!empty($teacherErrors)) {
                foreach ($teacherErrors as $teacherError) {
                    $this->addTeacherInError($errorContainer, $teacherError, $teacher);
                }
            }

            if (!empty($paymentItemComplementaryActivityErrors)) {
                foreach ($paymentItemComplementaryActivityErrors as $paymentItemComplementaryActivityError) {
                    $this->addComplementaryActivityInError(
                        $errorContainer,
                        $paymentItemComplementaryActivityError,
                        $paymentItemComplementaryActivity,
                        $teacher
                    );
                }

                continue;
            }

            $this->addComplementaryActivityToQualify($toQualifyContainer, $paymentItemComplementaryActivity, $teacher);
        }
    }

    private function addComplementaryActivityInError(
        ErrorContainerModel $errorContainer,
        ComplementaryActivityErrorEnum $error,
        PaymentItemComplementaryActivityModel $paymentItemComplementaryActivity,
        TeacherModel $teacher
    ): void {
        $errorTeacherContainer = $errorContainer
            ->getError($error)
            ->getTeacherContainer();
        $errorTeacher = $errorTeacherContainer
            ->getTeacher($teacher);

        if (null === $errorTeacher) {
            $errorTeacher = $errorTeacherContainer->addTeacher($teacher);
        }

        $errorTeacher
            ->getPaymentItemContainer()
            ->addComplementaryActivity($paymentItemComplementaryActivity);
    }

    private function addComplementaryActivityToQualify(
        ToQualifyContainerModel $toQualifyContainer,
        PaymentItemComplementaryActivityModel $paymentItemComplementaryActivity,
        TeacherModel $teacher
    ): void {
        $toQualifyTeacherContainer = $toQualifyContainer->getTeacherContainer();
        $toQualifyTeacher = $toQualifyTeacherContainer->getTeacher($teacher);

        if (null === $toQualifyTeacher) {
            $toQualifyTeacher = $toQualifyTeacherContainer->addTeacher($teacher);
        }

        $toQualifyPaymentItemContainer = $toQualifyTeacher->getPaymentItemContainer();
        $toQualifyComplementaryActivity = $toQualifyPaymentItemContainer->getComplementaryActivity(
            $paymentItemComplementaryActivity
        );

        if (null === $toQualifyComplementaryActivity) {
            $toQualifyPaymentItemContainer->addComplementaryActivity($paymentItemComplementaryActivity);
        }
    }
}

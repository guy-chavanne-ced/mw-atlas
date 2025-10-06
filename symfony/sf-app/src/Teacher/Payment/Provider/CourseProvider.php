<?php

namespace App\Teacher\Payment\Provider;

use App\Entity\AccountingEstablishment;
use App\Entity\PaymentPeriod;
use App\Entity\Teacher;
use App\Enum\Payment\Item\CourseErrorEnum;
use App\Repository\Igor\CourseRepository;
use App\Teacher\Payment\Helper\CourseErrorHelper;
use App\Teacher\Payment\Helper\TeacherErrorHelper;
use App\Teacher\Payment\Model\CourseInfoForErrorModel;
use App\Teacher\Payment\Model\ErrorContainerModel;
use App\Teacher\Payment\Model\PaymentDataModel;
use App\Teacher\Payment\Model\PaymentItemContainerModel;
use App\Teacher\Payment\Model\PaymentItemCourseModel;
use App\Teacher\Payment\Model\TeacherModel;
use App\Teacher\Payment\Model\ToQualifyContainerModel;
use App\Teacher\Payment\PaymentItemProviderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class CourseProvider extends AbstractPaymentItemProvider implements PaymentItemProviderInterface
{
    public function __construct(
        private CourseRepository $courseRepository,
        private TranslatorInterface $translator,
        private CourseErrorHelper $courseErrorHelper,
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
        $courses = $this->courseRepository->getCoursesForPayment(
            $user,
            $accountingEstablishment,
            $paymentPeriod,
            $teacher,
        );

        foreach ($courses as $course) {
            $courseActivityType = null !== $course['course_activity_type']
                ? (string) $course['course_activity_type']
                : null;
            $courseTeacherCounter = null !== $course['course_teacher_counter']
                ? (int) $course['course_teacher_counter']
                : null;
            $courseClassGroupCounter = null !== $course['course_class_group_counter']
                ? (int) $course['course_class_group_counter']
                : null;
            $courseContractLineCounter = null !== $course['course_contract_line_counter']
                ? (int) $course['course_contract_line_counter']
                : null;
            $courseInfoForError = new CourseInfoForErrorModel(
                $courseTeacherCounter,
                $courseClassGroupCounter,
                $courseContractLineCounter,
                $courseActivityType
            );
            $paymentItemCourseErrors = $this->courseErrorHelper->getErrors($courseInfoForError);
            $teacher = new TeacherModel(
                (int) $course['teacher_id'],
                (string) $course['teacher_last_name'],
                (string) $course['teacher_first_name'],
                (string) $course['teacher_social_security_number'],
                new PaymentItemContainerModel()
            );
            $teacherErrors = $this->teacherErrorHelper->getErrors($teacher);
            $courseStartAt = $course['course_start_at'];
            $courseStopAt = $course['course_stop_at'];
            $diff = $courseStartAt->diff($courseStopAt);
            $hours = ($diff->days * 24) + $diff->h + ($diff->i / 60);
            $paymentItemCourseId = null !== $course['payment_item_course_id']
                ? (int) $course['payment_item_course_id']
                : null;
            $paymentExportId = null !== $course['payment_export_id']
                ? (int) $course['payment_export_id']
                : null;
            $paymentItemStatusId = null !== $course['payment_item_status_id']
                ? (int) $course['payment_item_status_id']
                : null;
            $paymentItemCourse = new PaymentItemCourseModel(
                courseId: (int) $course['course_id'],
                accountingEstablishment: (string) $course['accounting_establishment_name'],
                contractNumber: (int) $course['contract_number'],
                standardContract: (string) $course['standard_contract'],
                startAt: $courseStartAt,
                stopAt: $courseStopAt,
                regionName: (string) $course['region_name'],
                brandName: (string) $course['brand_name'],
                paymentType: $this->translator->trans('payment.item.type.planified_activity'),
                promotionCode: (string) $course['promotion_code'],
                actionProductionCode: (string) $course['action_production_code'],
                rate: (float) $course['rate'],
                quantity: $hours,
                activityType: $courseActivityType,
                paymentItemCourseId: $paymentItemCourseId,
                paymentExportId: $paymentExportId,
                paymentItemStatusId: $paymentItemStatusId
            );

            if (!empty($teacherErrors)) {
                foreach ($teacherErrors as $teacherError) {
                    $this->addTeacherInError($errorContainer, $teacherError, $teacher);
                }
            }

            if (!empty($paymentItemCourseErrors)) {
                foreach ($paymentItemCourseErrors as $paymentItemCourseError) {
                    $this->addCourseInError($errorContainer, $paymentItemCourseError, $paymentItemCourse, $teacher);
                }

                continue;
            }

            $this->addCourseToQualify($toQualifyContainer, $paymentItemCourse, $teacher);
        }
    }

    private function addCourseInError(
        ErrorContainerModel $errorContainer,
        CourseErrorEnum $error,
        PaymentItemCourseModel $paymentItemCourse,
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
            ->addCourse($paymentItemCourse);
    }

    private function addCourseToQualify(
        ToQualifyContainerModel $toQualifyContainer,
        PaymentItemCourseModel $paymentItemCourse,
        TeacherModel $teacher
    ): void {
        $toQualifyTeacherContainer = $toQualifyContainer->getTeacherContainer();
        $toQualifyTeacher = $toQualifyTeacherContainer->getTeacher($teacher);

        if (null === $toQualifyTeacher) {
            $toQualifyTeacher = $toQualifyTeacherContainer->addTeacher($teacher);
        }

        $toQualifyPaymentItemContainer = $toQualifyTeacher->getPaymentItemContainer();
        $toQualifyCourse = $toQualifyPaymentItemContainer->getCourse($paymentItemCourse);

        if (null === $toQualifyCourse) {
            $toQualifyPaymentItemContainer->addCourse($paymentItemCourse);
        }
    }
}

<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Brand;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use App\Enum\Learning360\StatusEnum;
use App\Repository\StudentRepository;
use App\Repository\TeacherRepository;
use App\Repository\Hp\PromotionRepository;
use App\Repository\Hp\TdRepository;
use App\Repository\Igor\BrandRepository;
use App\Repository\SchoolRepository;
use App\Repository\TrainingPeriodRepository;
use Doctrine\ORM\NonUniqueResultException;

readonly class StatusResolver
{
    public function __construct(
        private TdRepository $tdRepository,
        private BrandRepository $brandRepository,
        private SchoolRepository $schoolRepository,
        private StudentRepository $studentRepository,
        private TeacherRepository $teacherRepository,
        private PromotionRepository $promotionRepository,
        private TrainingPeriodRepository $trainingPeriodRepository,
    ) {
    }

    /**
     * @throws NonUniqueResultException
     */
    public function resolve(object $object): StatusEnum
    {
        $objectMustBeExported = $this->mustBeExported(object: $object);
        if (!$objectMustBeExported) {
            return StatusEnum::NOTHING_TO_DO;
        }

        $learning360Object = $object->getLearning360Object();
        if (!$learning360Object) {
            return StatusEnum::CREATION_NEEDED;
        }

        $objectMustBeSynchronized = $this->mustBeSynchronized(object: $object);
        $hasLearning360Uid = $learning360Object->getLearning360Uid() !== null;
        if ($hasLearning360Uid && ($objectMustBeSynchronized || $this->isTeacherWithoutGroup(object: $object))) {
            return StatusEnum::UPDATE_NEEDED;
        }

        return StatusEnum::NOTHING_TO_DO;
    }

    /**
     * Returns whether an object should be exported
     * @throws NonUniqueResultException
     */
    private function mustBeExported(object $object): bool
    {
        if (!$object->getIgorUid()) {
            return false;
        }

        if ($object instanceof Student) {
            return $this->studentRepository->inYear($object->getId()) == 1;
        }

        if ($object instanceof Teacher) {
            return $this->teacherRepository->inYear($object->getId()) == 1;
        }

        if ($object instanceof Promotion) {
            return null !== $this->promotionRepository->isActive(promotion: $object);
        }

        if ($object instanceof Td) {
            return null !== $this->tdRepository->isActive(td: $object);
        }

        if ($object instanceof TrainingPeriod) {
            return null !== $this->trainingPeriodRepository->isActive(trainingPeriod: $object);
        }

        if ($object instanceof School) {
            return null !== $this->schoolRepository->isActive(school: $object);
        }

        if ($object instanceof Brand) {
            return null !== $this->brandRepository->isActive(brand: $object);
        }

        return false;
    }

    /**
     * Returns whether an object should be synchronized
     */
    private function mustBeSynchronized(object $object): ?bool
    {
        $l360Object = $object->getLearning360Object();
        if (!$l360Object) {
            return null;
        }

        return ($l360Object->isToSync() || $l360Object->isToSyncRight());
    }

    private function isTeacherWithoutGroup(object $object): bool
    {
        return $object instanceof Teacher && $object->getLearning360GroupTeacher() == null;
    }
}

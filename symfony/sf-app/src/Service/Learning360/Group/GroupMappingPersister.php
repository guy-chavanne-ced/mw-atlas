<?php

namespace App\Service\Learning360\Group;

use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Brand;
use App\Entity\Teacher;
use App\Entity\Learning360Brand;
use App\Entity\Learning360GroupTeacher;
use App\Entity\Learning360Promotion;
use App\Entity\Learning360School;
use App\Entity\Learning360SchoolTeacher;
use App\Entity\Learning360Td;
use App\Entity\Learning360TrainingPeriod;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use Doctrine\ORM\EntityManagerInterface;

readonly class GroupMappingPersister
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function persist(object $entity, string $groupId): void
    {
        if ($entity instanceof School) {
            $this->schoolCase($entity, $groupId);
        } else {
            $object = match (get_class($entity)) {
                Teacher::class => (new Learning360GroupTeacher())
                    ->setTeacher($entity)
                    ->setLearning360Uid($groupId)
                    ->setToSync(true)
                    ->setToSyncRight(false),

                Brand::class => (new Learning360Brand())
                    ->setBrand($entity)
                    ->setLearning360Uid($groupId)
                    ->setToSync(true)
                    ->setToSyncRight(false),

                TrainingPeriod::class => (new Learning360TrainingPeriod())
                    ->setTrainingPeriod($entity)
                    ->setLearning360Uid($groupId)
                    ->setToSync(true)
                    ->setToSyncRight(false),

                Promotion::class => (new Learning360Promotion())
                    ->setPromotion($entity)
                    ->setLearning360Uid($groupId)
                    ->setToSync(true)
                    ->setToSyncRight(false),

                Td::class => (new Learning360Td())
                    ->setTd($entity)
                    ->setLearning360Uid($groupId)
                    ->setToSync(true)
                    ->setToSyncRight(false),

                default => throw new \LogicException("Unsupported entity: " . get_class($entity)),
            };
            $this->em->persist($object);
            if ($entity instanceof Teacher) {
                $entity->setLearning360GroupTeacher($object);
            } else {
                $entity->setLearning360Object($object);
            }
            $this->em->persist($entity);
        }
    }


    private function schoolCase(School $school, string $groupId): void
    {
        if (null == $school->getLearning360Object()) {
            $object = (new Learning360School())
                ->setSchool($school)
                ->setLearning360Uid($groupId)
                ->setToSync(true)
                ->setToSyncRight(false);
            $this->em->persist($object);
            $this->em->flush();
            $school->setLearning360School($object);
        } else {
            $object = (new Learning360SchoolTeacher())
                ->setSchool($school)
                ->setLearning360Uid($groupId)
                ->setToSync(true)
                ->setToSyncRight(false);
            $this->em->persist($object);
            $school->setLearning360SchoolTeacher($object);
        }
    }

    public function setToSynchronize(object $entity): void
    {
        $entity->getLearning360Object()->setToSync(false);
        $entity->getLearning360Object()->setToSyncRight(false);
        $this->em->persist($entity);
        if ($entity instanceof School) {
            $entity->getLearning360SchoolTeacher()->setToSync(false);
        }
    }
}

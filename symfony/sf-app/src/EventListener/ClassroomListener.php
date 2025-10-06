<?php

namespace App\EventListener;

use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Service\AssignContractService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Symfony\Contracts\Service\Attribute\Required;

#[AsEntityListener(event: Events::preUpdate, method: 'preUpdate', entity: Classroom::class)]
#[AsEntityListener(event: Events::prePersist, method: 'prePersist', entity: Classroom::class)]
class ClassroomListener
{
    #[Required] public AssignContractService $assignContractService;
    #[Required] public EntityManagerInterface $entityManager;

    public function preUpdate(Classroom $classroom): void
    {
        $changeSet = $this->entityManager->getUnitOfWork()->getEntityChangeSet($classroom);

        /** @var ClassroomCategory $old */
        /** @var ClassroomCategory $new */
        foreach ($changeSet as $attrib => [$old, $new]) {
            if ($attrib === 'classroomCategory') {
                if ($old?->getId() !== $new?->getId()) {
                    $old && $old->setToSync(true);
                    $new && $new->setToSync(true);
                }
            }
        }
    }

    public function prePersist(Classroom $classroom): void
    {
        $classroom->getClassroomCategory()->setToSync(true);
    }
}

<?php

namespace App\EventListener;

use App\Entity\ActionProduction;
use App\Entity\Teacher;
use App\Entity\Hp\HpObject;
use App\Entity\Hp\Td;
use App\Service\AssignContractService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Symfony\Contracts\Service\Attribute\Required;

#[AsEntityListener(event: Events::postUpdate, method: 'postUpdate', entity: ActionProduction::class)]
class APListener
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public AssignContractService $assignContractService;

    public function postUpdate(ActionProduction $ap): void
    {
        $changeSet = $this->entityManager->getUnitOfWork()->getEntityChangeSet($ap);

        foreach ($changeSet as $attrib => [$old, $new]) {
            if ($attrib === 'coordinator') {
                /** @var Teacher $old */
                /** @var Teacher $new */
                if ($old?->getId() !== $new?->getId()) {
                    $this->assignContractService->checkApCourses($ap);
                }
            }
            if ($attrib === 'igorLongName' or $attrib === 'igorShortName' or $attrib === 'isPublic') {
                if ($old !== $new) {
                    /** @var Td $td */
                    foreach ($ap->getTds() as $td) {
                        /** @var HpObject $hpObject */
                        foreach ($td->getActiveHpObjects() as $hpObject) {
                            $hpObject->setToSync(true);
                            $this->entityManager->persist($hpObject);
                        }
                    }
                    if ($ap->getPromotion()) {
                        foreach ($ap->getPromotion()->getActiveHpObjects() as $hpObject) {
                            $hpObject->setToSync(true);
                            $this->entityManager->persist($hpObject);
                        }
                        $ap->getPromotion()->setToSync(true);
                        $this->entityManager->persist($ap->getPromotion());
                    }
                }
            }
        }
    }
}

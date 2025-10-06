<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\ActionProduction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class ApLinkTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //get SharedAp
        ($data['sharedAp'] = $this->entityManager->getRepository(ActionProduction::class)
            ->findOneBy(['igorUid' => $data['sharedAp']]))
        || $logs[] = $this->log('CANNOT FIND', 'sharedAp', $savData);

        //get LinkedAp
        ($data['linkedAp'] = $this->entityManager->getRepository(ActionProduction::class)
            ->findOneBy(['igorUid' => $data['linkedAp']]))
        || $logs[] = $this->log('CANNOT FIND', 'linkedAp', $savData);

        !empty($logs) && $data = $savData;
        return $logs;
    }
}

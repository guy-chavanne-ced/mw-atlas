<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Campus;
use App\Service\Igor\TypeConverter\TypeConverter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class BuildingTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //get Campus
        ($data['campus'] =
            $this->entityManager->getRepository(Campus::class)->findOneBy(['igorUid' => $data['campus']]))
        || $logs[] = $this->log('FIND', 'campus', $savData);

        return $logs;
    }
}

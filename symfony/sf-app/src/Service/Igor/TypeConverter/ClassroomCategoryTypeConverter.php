<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Building;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class ClassroomCategoryTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        ($data['building'] = $this->entityManager->getRepository(Building::class)->findOneBy(
            ['igorUid' => $data['building']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'building', $savData);

        return $logs;
    }
}

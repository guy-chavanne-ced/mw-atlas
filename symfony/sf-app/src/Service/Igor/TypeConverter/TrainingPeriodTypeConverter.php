<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Brand;
use App\Entity\Igor\Region;
use Doctrine\ORM\EntityManagerInterface;

class TrainingPeriodTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //get Brand
        ($data['brand'] = $this->entityManager->getRepository(Brand::class)->findOneBy(['igorUid' => $data['brand']]))
        || $logs[] = $this->log('CANNOT FIND', 'brand', $savData);

        //get Region
        ($data['region'] =
            $this->entityManager->getRepository(Region::class)->findOneBy(['igorUid' => $data['region']]))
        || $logs[] = $this->log('CANNOT FIND', 'region', $savData);

        return $logs;
    }
}

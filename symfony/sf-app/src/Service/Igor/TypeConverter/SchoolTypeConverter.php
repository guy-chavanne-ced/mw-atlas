<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Brand;
use App\Entity\Igor\Region;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class SchoolTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $logs = [];

        //get Brand
        $data['brand'] = $this->entityManager->getRepository(Brand::class)->findOneBy(['igorUid' => $data['brand']]);

        //get Region
        $data['region'] = $this->entityManager->getRepository(Region::class)->findOneBy(['igorUid' => $data['region']]);

        return $logs;
    }
}

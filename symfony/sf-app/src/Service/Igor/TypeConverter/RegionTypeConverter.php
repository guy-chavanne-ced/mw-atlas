<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Campus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class RegionTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        $campus = $this->entityManager->getRepository(Campus::class)->
        findOneBy(['hpRewriteName' => $data['igorName'] ? strtoupper($data['igorName']) : null]);
        !$campus
        && $campus = $this->entityManager->getRepository(Campus::class)->
        findOneBy(['igorName' => $data['igorName'] ? strtoupper($data['igorName']) : null]);

        $data['campus'] = $campus;

        return $logs;
    }
}

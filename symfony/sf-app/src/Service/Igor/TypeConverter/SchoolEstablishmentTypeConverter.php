<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\AccountingEstablishment;
use App\Entity\School;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class SchoolEstablishmentTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $logs = [];

        //get school
        $data['school'] = $this->entityManager->getRepository(School::class)->findOneBy(['igorUid' => $data['school']]);

        //get accountingEstablishment
        $data['establishment'] = $this->entityManager->getRepository(AccountingEstablishment::class)
            ->findOneBy(['igorUid' => $data['establishment']]);

        return $logs;
    }
}

<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CourseModuleTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    private string $yearName;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        $data['year'] = $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $this->yearName]);

        return $logs;
    }

    public function init(Year $year): void
    {
        $this->yearName = $year->getName();
    }
}

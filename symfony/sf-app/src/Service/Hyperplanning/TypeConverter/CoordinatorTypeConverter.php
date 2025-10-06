<?php

namespace App\Service\Hyperplanning\TypeConverter;

use App\Entity\Hp\HpPromotion;
use App\Entity\Hp\HpTeacher;
use App\Entity\Year;
use App\Service\Igor\TypeConverter\TypeConverter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CoordinatorTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    private string $yearName;

    public function init(Year $year)
    {
        $this->yearName = $year->getName();
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        if ($data['coordinator'] === null) {
            $data = null;
            return [];
        }

        $year = $this->entityManager->getRepository(Year::class)
            ->findOneBy(['name' => $this->yearName]);

        ($data['actionProduction'] = $this->entityManager->getRepository(HpPromotion::class)->findOneBy([
            'hpUid' => $data['promotion'],
            'year' => $year,
        ])?->getPromotion()?->getActionProduction())
        || $logs[] = $this->log('CANNOT FIND', 'actionProduction', ['actionProduction' => $data['promotion']]);

        ($data['teacher'] = $this->entityManager->getRepository(HpTeacher::class)->findOneBy([
            'hpUid' => $data['coordinator'],
            'year' => $year,
        ])?->getTeacher())
        || $logs[] = $this->log('CANNOT FIND', 'teacher', ['teacher' => $data['coordinator']], $data['coordinator']);

        $data['year'] = $year;

        unset($data['promotion']);
        unset($data['coordinator']);

        return $logs;
    }
}

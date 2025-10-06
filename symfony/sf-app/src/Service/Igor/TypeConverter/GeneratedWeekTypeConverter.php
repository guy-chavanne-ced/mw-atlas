<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\ClassGroup;
use App\Entity\Week;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class GeneratedWeekTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //getClassgroup
        ($data['classGroup'] = $this->entityManager->getRepository(ClassGroup::class)->getForGeneratedWeekImport($data))
        || $logs[] = $this->log(
            'CANNOT FIND',
            'classGroup',
            ['classGroup' => $data['apCode'] . '-' . $data['groupNumber']]
        );

        unset($data['apCode']);
        unset($data['groupNumber']);

        //convert startAt
        try {
            if ($data['startAt'] === '') {
                $data['startAt'] = null;
            } elseif ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['startAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        $data['week'] = $data['startAt']
            ? $this->entityManager->getRepository(Week::class)->findOneBy(['startAt' => $data['startAt']])
            : null;

        unset($data['startAt']);

        if (!empty($logs)) {
            $data = $savData;
            $data['igorUid'] = $savData['apCode'] . '-' . $savData['groupNumber'];
        }
        return $logs;
    }
}

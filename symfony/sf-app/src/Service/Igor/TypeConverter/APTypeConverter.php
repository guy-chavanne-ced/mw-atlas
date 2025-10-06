<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\TrainingPeriod;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class APTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        $data['isPublic'] !== null
        && $data['isPublic'] = (bool)$data['isPublic'];

        $data['inIgor'] == true
            ? $data['inIgor'] = true
            : $data['inIgor'] = false;

        try {
            if ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['startAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        try {
            if ($data['stopAt']) {
                ($data['stopAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['stopAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        ($data['trainingPeriod'] = $this->entityManager->getRepository(TrainingPeriod::class)->findOneBy(
            ['igorUid' => $data['trainingPeriod']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'trainingPeriod', $savData);

        return $logs;
    }
}

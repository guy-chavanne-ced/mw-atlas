<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class IgorCourseTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert startAt
        try {
            ($data['startAt'] = \DateTimeImmutable::createFromFormat(
                'Y-m-d H:i:s.u',
                $data['startAt']
            ))
            || throw new \Exception();
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt
        try {
            ($data['stopAt'] = \DateTimeImmutable::createFromFormat(
                'Y-m-d H:i:s.u',
                $data['stopAt']
            ))
            || throw new \Exception();
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        //find Course by apCode, groupNumber, start, stop
        $data['course'] = $this->entityManager->getRepository(Course::class)->getForIgorCheck($data);

        return $logs;
    }
}

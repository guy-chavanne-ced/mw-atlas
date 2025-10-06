<?php

namespace App\Service\Igor\TypeConverter;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CourseCheckTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert teacherName
        $data['teacherName'] = strtolower($data['teacherName']);

        //convert classroomIgorUids
        if ($data['classroomIgorUids']) {
            $data['classroomIgorUids'] = explode(';', $data['classroomIgorUids']);
        }

        //convert startAt
        try {
            if ($data['startAt']) {
                $startAt = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s.u', $data['startAt']);
                $data['startAt'] = $startAt->format("Y-m-d") . 'T' . $startAt->format("H:i:s") . 'Z';
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt
        try {
            if ($data['stopAt']) {
                $stopAt = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s.u', $data['stopAt']);
                $data['stopAt'] = $stopAt->format("Y-m-d") . 'T' . $stopAt->format("H:i:s") . 'Z';
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        return $logs;
    }
}

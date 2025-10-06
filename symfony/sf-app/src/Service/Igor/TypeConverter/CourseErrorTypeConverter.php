<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Error;
use App\Entity\Igor\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CourseErrorTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //get course
        ($data['course'] = $this->entityManager->getReference(Course::class, $data['course']))
        || $logs[] = $this->log('CANNOT FIND', 'course', $savData);

        //get error
        ($data['error'] = $this->entityManager->getReference(Error::class, $data['error']))
        || $logs[] = $this->log('CANNOT FIND', 'error', $savData);

        return $logs;
    }
}

<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\ClassroomCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class ClassroomTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //cast inIgor
        $data['inIgor'] = (bool)$data['inIgor'];

        //cast capacity
        $data['capacity'] = (int)$data['capacity'];

        //cast level
        $data['level'] = (int)$data['level'];

        //get ClassroomCategory
        ($data['classroomCategory'] = $this->entityManager->getRepository(ClassroomCategory::class)->findOneBy(
            ['igorUid' => $data['classroomCategory'] . '-' . $data['building']]
        ))
        || $logs[] = $this->log('CANNOT FIND', 'classroomCategory', $savData);
        unset($data['building']);

        return $logs;
    }
}

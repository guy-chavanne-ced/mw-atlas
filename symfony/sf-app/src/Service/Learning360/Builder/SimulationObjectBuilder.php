<?php

namespace App\Service\Learning360\Builder;

use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Brand;
use App\Entity\Igor\Student;
use App\Entity\Igor\Teacher;
use App\Entity\School;
use App\Entity\TrainingPeriod;

class SimulationObjectBuilder
{
    /**
     * @param object $object
     * @return array
     */
    public function build(object $object): array
    {
        $objectIgorUid = $object->getIgorUid();
        $result = match (true) {
            $object instanceof Brand => (object) [
                'type' => 'Brand',
                'name' => $object->getIgorLongName()
            ],

            $object instanceof School => (object) [
                'type' => 'School',
                'name' => sprintf(
                    '%s (%s)',
                    $object->getBrand()->getIgorShortName(),
                    $object->getRegion()->getIgorName()
                )
            ],

            $object instanceof Promotion => (object) [
                'type' => 'Promotion',
                'name' => $object->getIgorName()
            ],

            $object instanceof Td => (object) [
                'type' => 'Td',
                'name' => $object->getIgorName()
            ],

            $object instanceof TrainingPeriod => (object) [
                'type' => 'TrainingPeriod',
                'name' => $object->getName()
            ],

            $object instanceof Student => (object) [
                'type' => 'Student',
                'name' =>
                    sprintf(
                        '%s %s',
                        $object->getFirstName(),
                        $object->getName()
                    )
            ],

            $object instanceof Teacher => (object) [
                'type' => 'Teacher',
                'name' =>
                    sprintf(
                        '%s %s',
                        $object->getFirstName(),
                        $object->getName()
                    )
            ],
            default => (object) ['type' => 'Unknown', 'name' => 'No name found'],
        };

        return [$result->type, $objectIgorUid, $result->name];
    }
}

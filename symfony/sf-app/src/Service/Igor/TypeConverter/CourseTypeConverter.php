<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\ActionProduction;
use App\Entity\Contract;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\CourseModule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class CourseTypeConverter extends TypeConverter
{
    #[Required] public EntityManagerInterface $entityManager;

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert courseModule
        $courseModule = $this->entityManager->getRepository(CourseModule::class)->findOneBy(
            ['igorUid' => $data['courseModule']]
        );

        if ($courseModule) {
            $courseModuleLabel = null;
        } else {
            if ($data['courseModule'] === 'COMMENTAIRE') {
                $courseModuleLabel = trim($data['comment']);
            } else {
                $courseModuleLabel = trim($data['courseModule']);
            }
        }

        $data['courseModule'] = $courseModule;
        $data['courseModuleLabel'] = $courseModuleLabel;

        unset($data['comment']);

        !$courseModule && !$courseModuleLabel
        && $logs[] = $this->log('CANNOT FIND', 'courseModule', $savData);

        //convert startAt
        try {
            if ($data['startAt']) {
                ($data['startAt'] = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $data['startAt']))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'startAt', $savData);
        }

        //convert stopAt
        try {
            if ($data['stopAt']) {
                ($data['stopAt'] = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $data['stopAt']))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'stopAt', $savData);
        }

        //get Contract
        $data['contract'] =
            $this->entityManager->getRepository(Contract::class)->findOneBy([
                'igorUid' => $data['contract'],
                'amendmentContractNumber' => $data['amendmentContractNumber'],
            ]);
//        ($data['contract'] =
//            $this->entityManager->getRepository(Contract::class)->findOneBy([
//                'igorUid' => $data['contract'],
//                'amendmentContractNumber' => $data['amendmentContractNumber'],
//            ]))
//        || $logs[] = $this->log(
//            'CANNOT FIND',
//            'contract',
//            $savData,
//            $savData['contract'] . '-' . $savData['amendmentContractNumber']
//        );

        //get Teacher
        $data['teacher'] = $data['contract']?->getTeacher();

        unset($data['amendmentContractNumber']);

        //get promotion and tds
        $td = $promotion = null;
        $ap = $this->entityManager->getRepository(ActionProduction::class)->findOneBy([
            'actionProductionCode' => $data['ap'],
        ]);
        if ($ap && '10' === $data['groupNumber']) {
            $promotion = $this->entityManager->getRepository(Promotion::class)->findOneBy([
                'actionProduction' => $ap,
            ]);
        } else {
            $td = $this->entityManager->getRepository(Td::class)->findOneBy([
                'actionProduction' => $ap,
                'groupNumber' => $data['groupNumber']
            ]);
        }

        $data['td'] = $td;
        $data['promotion'] = $promotion;

        !$td && !$promotion && $logs[] = $this->log(
            'CANNOT FIND',
            'classGroup',
            $savData,
            $savData['ap'] . '-' . $savData['groupNumber']
        );
        unset($data['ap']);
        unset($data['groupNumber']);

        return $logs;
    }
}

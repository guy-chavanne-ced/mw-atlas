<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\ActionProduction;
use App\Entity\Contract;
use App\Entity\Igor\Brand;
use App\Entity\Igor\Campus;
use Doctrine\ORM\EntityManagerInterface;

class ContractLineTypeConverter extends TypeConverter
{
    private array $contractIds = [];
    private array $apIds = [];

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        foreach ($this->entityManager->getRepository(Contract::class)->getIgorUids() as $res) {
            $this->contractIds[$res['igor_uid'] . '-' . $res['amendment_contract_number']] = $res['id'];
        }
        foreach ($this->entityManager->getRepository(ActionProduction::class)->getIgorCodes() as $res) {
            $this->apIds[$res['action_production_code']] = $res['id'];
        }
    }

    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert igorCreatedAt
        try {
            if ($data['igorCreatedAt'] === '') {
                $data['igorCreatedAt'] = null;
            } elseif ($data['igorCreatedAt']) {
                ($data['igorCreatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['igorCreatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorCreatedAt', $savData);
        }

        //convert igorUpdatedAt
        try {
            if ($data['igorUpdatedAt'] === '') {
                $data['igorUpdatedAt'] = null;
            } elseif ($data['igorUpdatedAt']) {
                ($data['igorUpdatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u',
                    $data['igorUpdatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorUpdatedAt', $savData);
        }

        //get Contract
        if (key_exists($data['contract'] . '-' . $data['amendmentContractNumber'], $this->contractIds)) {
            $data['contract'] = $this->entityManager->getReference(
                Contract::class,
                $this->contractIds[$data['contract'] . '-' . $data['amendmentContractNumber']]
            );
        } else {
            $data['contract'] = null;
            $logs[] = $this->log(
                'CANNOT FIND',
                'contract',
                $savData,
                $savData['contract'] . '-' . $savData['amendmentContractNumber']
            );
        }
        unset($data['amendmentContractNumber']);

        //get Brand
        ($data['brand'] = $this->entityManager->getRepository(Brand::class)
            ->findOneBy(['igorUid' => $data['brand'],]))
        || $logs[] = $this->log('CANNOT FIND', 'brand', $savData);

        //get Campus
        $campus = null;
        if ($data['campus'] !== null) {
            $campus = $this->entityManager->getRepository(Campus::class)->
            findOneBy(['hpRewriteName' => $data['campus'] ? strtoupper($data['campus']) : null]);
            !$campus
            && $campus = $this->entityManager->getRepository(Campus::class)->
            findOneBy(['igorName' => $data['campus'] ? strtoupper($data['campus']) : null]);
        }

        $campus
            ? $data['campus'] = $campus
            : $logs[] = $this->log('FIND', 'campus', $savData);

        //get AP
        if (key_exists($data['actionProduction'], $this->apIds)) {
            $data['actionProduction'] = $this->entityManager->getReference(
                ActionProduction::class,
                $this->apIds[$data['actionProduction']]
            );
        } else {
            $data['actionProduction'] = null;
            $logs[] = $this->log('CANNOT FIND', 'actionProduction', $savData);
        }

        if ($data['brand'] === null && $data['campus'] === null && $data['actionProduction'] === null) {
            $logs = [];
            $data = null;
        }

        return $logs;
    }
}

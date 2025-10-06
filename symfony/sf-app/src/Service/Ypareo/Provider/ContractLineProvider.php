<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionContractLineModel;
use App\Service\Ypareo\Model\ContractLineModel;
use App\Service\Ypareo\Repository\ContractLineRepository;
use App\Service\Ypareo\YpareoRequester;

class ContractLineProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly ContractLineRepository $contractLineRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function findAll(): CollectionContractLineModel
    {
        $data = new CollectionContractLineModel();
        $sql = $this->contractLineRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $contractLine) {
            $data->addElement(
                new ContractLineModel(
                    ypareoUid: $contractLine['YPAREO_UID'],
                    contract: $contractLine['CONTRACT'],
                    actionProduction: $contractLine['ACTION_PRODUCTION'],
                    courseType: $contractLine['COURSE_TYPE'],
                    cost: $contractLine['COST'],
                )
            );
        }

        return $data;
    }
}

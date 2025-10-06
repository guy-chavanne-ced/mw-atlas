<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionContractModel;
use App\Service\Ypareo\Model\ContractModel;
use App\Service\Ypareo\Repository\ContractRepository;
use App\Service\Ypareo\YpareoRequester;

class ContractProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly ContractRepository $contractRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function findAll(): CollectionContractModel
    {
        $data = new CollectionContractModel();
        $sql = $this->contractRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $contract) {
            $data->addElement(new ContractModel(
                $contract['YPAREO_UID'],
                $contract['TEACHER'],
                $contract['ACCOUNTING_ESTABLISHMENT'],
                $contract['CONTRACT_STATUS'],
                $contract['STANDARD_CONTRACT'],
                $contract['START_AT'],
                $contract['STOP_AT'],
                $contract['AMENDMENT_CONTRACT_NUMBER'],
            ));
        }

        return $data;
    }
}

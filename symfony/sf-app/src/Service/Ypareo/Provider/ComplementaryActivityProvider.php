<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionComplementaryActivityModel;
use App\Service\Ypareo\Model\ComplementaryActivityModel;
use App\Service\Ypareo\Repository\ComplementaryActivityRepository;
use App\Service\Ypareo\YpareoRequester;

class ComplementaryActivityProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly ComplementaryActivityRepository $complementaryActivityRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function findAll(): CollectionComplementaryActivityModel
    {
        $data = new CollectionComplementaryActivityModel();
        $sql = $this->complementaryActivityRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $complementaryActivity) {
            $data->addElement(
                new ComplementaryActivityModel(
                    ypareoUid: $complementaryActivity['YPAREO_UID'],
                    contract: $complementaryActivity['CONTRACT'],
                    type: $complementaryActivity['TYPE'],
                    cost: $complementaryActivity['COST'],
                    quantity: $complementaryActivity['QUANTITY'],
                    applicationDate: $complementaryActivity['APPLICATION_DATE'],
                    actionProduction: $complementaryActivity['ACTION_PRODUCTION_CODE'],
                )
            );
        }

        return $data;
    }
}

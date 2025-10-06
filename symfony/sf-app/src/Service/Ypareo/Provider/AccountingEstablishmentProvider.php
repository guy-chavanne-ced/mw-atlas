<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionAccountingEstablishmentModel;
use App\Service\Ypareo\Model\AccountingEstablishmentModel;
use App\Service\Ypareo\Repository\AccountingEstablishmentRepository;
use App\Service\Ypareo\YpareoRequester;

class AccountingEstablishmentProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly AccountingEstablishmentRepository $ypareoAccountingEstablishmentRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function getYpareoAccountingEstablishmentsForUpdateYpareoUid(): CollectionAccountingEstablishmentModel
    {
        $data = new CollectionAccountingEstablishmentModel();
        $sql = $this->ypareoAccountingEstablishmentRepository->getIgorAndYpareoAccountingEstablishmentIds();

        foreach ($this->ypareoRequester->execute($sql) as $accountingEstablishment) {
            $data->addElement(
                new AccountingEstablishmentModel(
                    igorUid: $accountingEstablishment['IGOR_UID'],
                    ypareoUid: $accountingEstablishment['YPAREO_UID']
                ),
            );
        }

        return $data;
    }

    public function findAll(): CollectionAccountingEstablishmentModel
    {
        $data = new CollectionAccountingEstablishmentModel();
        $sql = $this->ypareoAccountingEstablishmentRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $accountingEstablishment) {
            $data->addElement(
                new AccountingEstablishmentModel(
                    igorUid: $accountingEstablishment['IGOR_UID'],
                    ypareoUid: $accountingEstablishment['YPAREO_UID'],
                    name: $accountingEstablishment['NOM_SITE'],
                )
            );
        }

        return $data;
    }
}

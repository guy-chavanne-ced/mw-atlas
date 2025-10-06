<?php

namespace App\Service\Ypareo\Provider;

use App\Enum\EnumHelper;
use App\Enum\StandardContractEnum;
use App\Service\Ypareo\Model\CollectionStandardContractModel;
use App\Service\Ypareo\Model\StandardContractModel;
use App\Service\Ypareo\Repository\StandardContractRepository;
use App\Service\Ypareo\YpareoRequester;

class StandardContractProvider extends AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
        protected readonly StandardContractRepository $standardContractRepository,
    ) {
        parent::__construct($ypareoRequester);
    }

    public function findAll(): CollectionStandardContractModel
    {
        $data = new CollectionStandardContractModel();
        $sql = $this->standardContractRepository->findAll();

        foreach ($this->ypareoRequester->execute($sql) as $teacher) {
            $data->addElement(new StandardContractModel(
                $teacher['CODE_TYPE_MISSION'],
                $teacher['NOM_TYPE_MISSION'],
                \in_array($teacher['NOM_TYPE_MISSION'], EnumHelper::values(StandardContractEnum::class), true),
            ));
        }

        return $data;
    }
}

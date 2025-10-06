<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\Repository\DiplomaPreparedRepository;
use App\Service\Ypareo\YpareoRequester;

class DiplomaPreparedProvider
{
    public function __construct(
        private readonly YpareoRequester $ypareoRequester,
        private readonly DiplomaPreparedRepository $diplomaPreparedRepository,
    ) {
    }

    public function findAllByShortName(): array
    {
        $sql = $this->diplomaPreparedRepository->findAll();

        return \array_column(
            $this->ypareoRequester->execute($sql),
            'CODE_DIPLOME_PREPARE',
            'ABREGE_DIPLOME_PREPARE'
        );
    }
}

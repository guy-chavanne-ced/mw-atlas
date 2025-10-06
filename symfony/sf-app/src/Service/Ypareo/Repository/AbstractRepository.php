<?php

namespace App\Service\Ypareo\Repository;

use App\Service\Ypareo\YpareoConnection;
use App\Doctrine\DBAL\Query\InterpolateQueryBuilder;

abstract class AbstractRepository
{
    public function createQueryBuilder()
    {
        return new InterpolateQueryBuilder(YpareoConnection::getInstance());
    }
}

<?php

namespace App\Service\Ypareo\Provider;

use App\Service\Ypareo\YpareoRequester;

abstract class AbstractProvider
{
    public function __construct(
        protected YpareoRequester $ypareoRequester,
    ) {
    }
}

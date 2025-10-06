<?php

namespace App\Interface;

use App\Entity\Year;

interface InterfaceHpTd
{
    public function getPartitionUid(Year $year);

    public function getHpName();

    public function getHpLongName();

    public function getHpCode();

    public function getHpIdentifier();
}

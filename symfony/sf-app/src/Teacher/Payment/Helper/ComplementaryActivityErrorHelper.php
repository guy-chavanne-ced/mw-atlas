<?php

namespace App\Teacher\Payment\Helper;

use App\Enum\Payment\Item\ComplementaryActivityErrorEnum;
use App\Teacher\Payment\Model\ComplementaryActivityInfoForErrorModel;

readonly class ComplementaryActivityErrorHelper
{
    /**
     * @return ComplementaryActivityErrorEnum[]
     */
    public function getErrors(ComplementaryActivityInfoForErrorModel $complementaryActivityInfoForError): array
    {
        $errors = [];

        if (null === $complementaryActivityInfoForError->getActionProductionCode()) {
            $errors[] = ComplementaryActivityErrorEnum::WITHOUT_GROUP;
        }

        if (null === $complementaryActivityInfoForError->getContractLineId()) {
            $errors[] = ComplementaryActivityErrorEnum::WITH_GROUP_AND_INVALID_CONTRACT;
        }

        return $errors;
    }
}

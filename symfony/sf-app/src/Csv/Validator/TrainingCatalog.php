<?php

namespace App\Csv\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class TrainingCatalog extends Constraint
{
    public string $unknownPreparedDiploma = 'csv.training_catalog.unknown_prepared_diploma';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

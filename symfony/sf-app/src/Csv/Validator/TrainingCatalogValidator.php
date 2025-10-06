<?php

namespace App\Csv\Validator;

use App\Csv\Model\TrainingCatalogModel;
use App\Service\Ypareo\Provider\DiplomaPreparedProvider;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class TrainingCatalogValidator extends ConstraintValidator
{
    public function __construct(
        private readonly DiplomaPreparedProvider $diplomaPreparedProvider,
        private readonly array $trainingCatalogLevels,
        private ?array $diplomaPreparedYpareoIds = null,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof TrainingCatalog) {
            throw new UnexpectedTypeException($constraint, TrainingCatalog::class);
        }

        if (!$value instanceof TrainingCatalogModel) {
            throw new UnexpectedTypeException($constraint, TrainingCatalogModel::class);
        }

        if (null === $this->diplomaPreparedYpareoIds) {
            $this->diplomaPreparedYpareoIds = $this->diplomaPreparedProvider->findAllByShortName();
        }

        $diplomaPreparedShortName = $this->trainingCatalogLevels[$value->getProgramLevel()];

        if (!isset($this->diplomaPreparedYpareoIds[$diplomaPreparedShortName])) {
            $this
                ->context
                ->buildViolation($constraint->unknownPreparedDiploma)
                ->addViolation();
        }
    }
}

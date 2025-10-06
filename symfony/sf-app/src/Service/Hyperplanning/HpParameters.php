<?php

namespace App\Service\Hyperplanning;

use App\Service\Hyperplanning\Model\HpYearParametersModel;

class HpParameters
{
    private array $parameters = [];

    public function setParameters(array $parameters): static
    {
        $this->parameters = $parameters;

        return $this;
    }

    public function getParametersByYearName(string $yearName): HpYearParametersModel
    {
        if (!isset($this->parameters[$yearName])) {
            throw new \InvalidArgumentException(
                \sprintf('Parameters hyper planning for year name %s unknown.', $yearName)
            );
        }

        return new HpYearParametersModel(
            $this->parameters[$yearName]['HP_HOST'],
            $this->parameters[$yearName]['HP_WSDL'],
            $this->parameters[$yearName]['HP_LOGIN'],
            $this->parameters[$yearName]['HP_PWD'],
            $this->parameters[$yearName]['HP_COURSE'],
        );
    }
}

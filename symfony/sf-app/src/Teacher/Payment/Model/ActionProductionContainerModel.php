<?php

namespace App\Teacher\Payment\Model;

class ActionProductionContainerModel
{
    public function __construct(
        /** @var ActionProductionModel[] */
        private array $actionProductions = [],
    ) {
    }

    public function getActionProductions(): array
    {
        return $this->actionProductions;
    }

    public function addActionProduction(ActionProductionModel $actionProduction): static
    {
        if (!isset($this->actionProductions[$actionProduction->getId()])) {
            $this->actionProductions[$actionProduction->getId()] = $actionProduction;
        }

        return $this;
    }

    public function getActionProduction(ActionProductionModel $actionProduction): ?ActionProductionModel
    {
        return $this->actionProductions[$actionProduction->getId()] ?? null;
    }
}

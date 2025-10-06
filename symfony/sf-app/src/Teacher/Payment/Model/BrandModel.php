<?php

namespace App\Teacher\Payment\Model;

class BrandModel
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly ActionProductionContainerModel $actionProductionContainer,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getActionProductionContainer(): ActionProductionContainerModel
    {
        return $this->actionProductionContainer;
    }
}

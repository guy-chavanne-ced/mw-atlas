<?php

namespace App\Service\Ypareo\Converter;

use App\Entity\ActionProduction;
use App\Repository\ActionProductionRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class ActionProductionConverter implements ConverterInterface
{
    private ?array $actionProductions = null;

    public function __construct(
        private readonly ActionProductionRepository $actionProductionRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return ActionProduction
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->actionProductions) {
            $this->setActionProductions();
        }

        $actionProductionCode = (string) $value;

        if (isset($this->actionProductions[$actionProductionCode])) {
            return $this->entityManager->getReference(
                ActionProduction::class,
                $this->actionProductions[$actionProductionCode]
            );
        }

        throw new ConverterException('CANNOT CONVERT ACTION PRODUCTION');
    }

    private function setActionProductions(): static
    {
        $this->actionProductions = $this->actionProductionRepository->getActionProductionCodes();

        return $this;
    }
}

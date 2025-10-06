<?php

namespace App\Service\Igor\Converter;

use App\Entity\ActionProduction;
use App\Repository\ActionProductionRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class ActionProductionConverter implements ConverterInterface
{
    private ?array $actionProductionCodes = null;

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
        if (null === $this->actionProductionCodes) {
            $this->setActionProductionCodes();
        }

        $actionProductionCode = (string) $value;

        if (isset($this->actionProductionCodes[$actionProductionCode])) {
            return $this->entityManager->getReference(
                ActionProduction::class,
                $this->actionProductionCodes[$actionProductionCode]
            );
        }

        throw new ConverterException('CANNOT CONVERT ACTION PRODUCTION');
    }

    private function setActionProductionCodes(): static
    {
        $this->actionProductionCodes = $this->actionProductionRepository->getActionProductionCodes();

        return $this;
    }
}

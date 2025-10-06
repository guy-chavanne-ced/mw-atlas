<?php

namespace App\Service\Converter;

use App\Entity\ContractStatus;
use App\Repository\ContractStatusRepository;
use Doctrine\ORM\EntityManagerInterface;

class ContractStatusConverter implements ConverterInterface
{
    private ?array $contractStatuses = null;

    public function __construct(
        private readonly ContractStatusRepository $contractStatusRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return ContractStatus
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->contractStatuses) {
            $this->setContractStatuses();
        }

        if (isset($this->contractStatuses[$value])) {
            return $this->entityManager->getReference(
                ContractStatus::class,
                $this->contractStatuses[$value]
            );
        }

        throw new ConverterException('CANNOT CONVERT CONTRACT STATUS');
    }

    private function setContractStatuses(): static
    {
        $this->contractStatuses = $this->contractStatusRepository->getIdsIndexedByLabel();

        return $this;
    }
}

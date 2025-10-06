<?php

namespace App\Service\Converter;

use App\Entity\ContractStatus;
use App\Entity\StandardContract;
use App\Repository\StandardContractRepository;
use Doctrine\ORM\EntityManagerInterface;

class StandardContractConverter implements ConverterInterface
{
    private ?array $standardContracts = null;

    public function __construct(
        private readonly StandardContractRepository $standardContractRepository,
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
        if (null === $this->standardContracts) {
            $this->setStandardContracts();
        }

        if (isset($this->standardContracts[$value])) {
            return $this->entityManager->getReference(
                StandardContract::class,
                $this->standardContracts[$value]
            );
        }

        throw new ConverterException('CANNOT CONVERT STANDARD CONTRACT');
    }

    private function setStandardContracts(): static
    {
        $this->standardContracts = $this->standardContractRepository->getIdsIndexedByLabel();

        return $this;
    }
}

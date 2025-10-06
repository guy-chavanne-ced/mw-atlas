<?php

namespace App\Service\Ypareo\Converter;

use App\Entity\Contract;
use App\Repository\ContractRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class ContractConverter implements ConverterInterface
{
    private ?array $contracts = null;

    public function __construct(
        private readonly ContractRepository $contractRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return Contract
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->contracts) {
            $this->setContracts();
        }

        $ypareoUid = (int) $value;

        if (isset($this->contracts[$ypareoUid])) {
            return $this->entityManager->getReference(Contract::class, $this->contracts[$ypareoUid]);
        }

        throw new ConverterException('CANNOT CONVERT CONTRACT');
    }

    private function setContracts(): static
    {
        $this->contracts = $this->contractRepository->getYpareoUids();

        return $this;
    }
}

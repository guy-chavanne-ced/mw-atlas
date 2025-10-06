<?php

namespace App\Service\Ypareo\Converter;

use App\Entity\AccountingEstablishment;
use App\Repository\AccountingEstablishmentRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class AccountingEstablishmentConverter implements ConverterInterface
{
    private ?array $accountingEstablishments = null;

    public function __construct(
        private readonly AccountingEstablishmentRepository $accountingEstablishmentRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return AccountingEstablishment
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->accountingEstablishments) {
            $this->setAccountingEstablishments();
        }

        $ypareoUid = (int) $value;

        if (isset($this->accountingEstablishments[$ypareoUid])) {
            return $this->entityManager->getReference(
                AccountingEstablishment::class,
                $this->accountingEstablishments[$ypareoUid]
            );
        }

        throw new ConverterException('CANNOT CONVERT ACCOUNTING ESTABLISHMENT');
    }

    private function setAccountingEstablishments(): static
    {
        $this->accountingEstablishments = $this->accountingEstablishmentRepository->getYpareoUids();

        return $this;
    }
}

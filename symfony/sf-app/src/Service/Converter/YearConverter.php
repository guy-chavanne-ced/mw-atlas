<?php

namespace App\Service\Converter;

use App\Entity\Teacher;
use App\Entity\Year;
use App\Repository\YearRepository;
use Doctrine\ORM\EntityManagerInterface;

class YearConverter implements ConverterInterface
{
    private ?array $years = null;

    public function __construct(
        private readonly YearRepository $yearRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return Teacher
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->years) {
            $this->setYears();
        }

        $id = (int)$value;

        if (isset($this->years[$id])) {
            return $this->entityManager->getReference(Year::class, $this->years[$id]);
        }

        throw new ConverterException('CANNOT CONVERT YEAR');
    }

    private function setYears(): static
    {
        $this->years = $this->yearRepository->getActiveIds();

        return $this;
    }
}

<?php

namespace App\Service;

use App\Entity\Year;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class YearService
{
    #[Required] public EntityManagerInterface $entityManager;

    public function __construct(public string $yearString)
    {
    }

    public function getFirstActiveYear(): ?Year
    {
        return $this->entityManager->getRepository(Year::class)?->getFirstActiveYear();
    }

    public function getLastActiveYear(): Year
    {
        return $this->entityManager->getRepository(Year::class)->getLastActiveYear();
    }

    public function getShortYearPrevious($nbYear = 1, Year $year = null): string
    {
        $year = $year ?? $this->getFirstActiveYear();
        return (string)((int)substr($year->getName(), 0, 2) - $nbYear);
    }

    public function getFirstDay($yearName = null): ?\DateTimeImmutable
    {
        if ($yearName) {
            return $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $yearName])?->getStartAt();
        } else {
            return $this->getFirstActiveYear()?->getStartAt();
        }
    }

    public function getLastDay($yearName = null): \DateTimeImmutable
    {
        if ($yearName) {
            return $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $yearName])->getStopAt();
        } else {
            return $this->getFirstActiveYear()->getStopAt();
        }
    }

    public function getPreviousYear(Year $year = null, $nbYear = 1): ?Year
    {
        $year = $year ?? $this->getFirstActiveYear();
        $start = (string)((int)substr($year->getName(), 0, 2));
        $previousName = ($start - $nbYear) . ($start - $nbYear + 1);
        return $this->entityManager->getRepository(Year::class)->findOneBy(['name' => $previousName]);
    }
}

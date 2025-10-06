<?php

namespace App\Entity\Igor;

use App\Entity\Year;
use App\Repository\Igor\ClassGroupYearRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClassGroupYearRepository::class)]
class ClassGroupYear
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: ClassGroup::class, inversedBy: 'classGroupYears')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?ClassGroup $classGroup = null;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Year::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Year $year = null;

    public function getClassGroup(): ?ClassGroup
    {
        return $this->classGroup;
    }

    public function setClassGroup(?ClassGroup $classGroup): static
    {
        $this->classGroup = $classGroup;

        return $this;
    }

    public function getYear(): ?Year
    {
        return $this->year;
    }

    public function setYear(?Year $year): static
    {
        $this->year = $year;

        return $this;
    }
}

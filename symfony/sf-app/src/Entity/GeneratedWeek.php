<?php

namespace App\Entity;

use App\Entity\Igor\ClassGroup;
use App\Repository\GeneratedWeekRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GeneratedWeekRepository::class)]
class GeneratedWeek
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ClassGroup $classGroup = null;

    #[ORM\ManyToOne]
    private ?Week $week = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClassGroup(): ?ClassGroup
    {
        return $this->classGroup;
    }

    public function setClassGroup(?ClassGroup $classGroup): static
    {
        $this->classGroup = $classGroup;

        return $this;
    }

    public function getWeek(): ?Week
    {
        return $this->week;
    }

    public function setWeek(?Week $week): static
    {
        $this->week = $week;

        return $this;
    }
}

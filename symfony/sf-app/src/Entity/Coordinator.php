<?php

namespace App\Entity;

use App\Repository\CoordinatorRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoordinatorRepository::class)]
class Coordinator
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'coordinators')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ActionProduction $actionProduction = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Teacher $teacher = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Year $year = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getActionProduction(): ?ActionProduction
    {
        return $this->actionProduction;
    }

    public function setActionProduction(?ActionProduction $actionProduction): static
    {
        $this->actionProduction = $actionProduction;

        return $this;
    }

    public function getTeacher(): ?Teacher
    {
        return $this->teacher;
    }

    public function setTeacher(?Teacher $teacher): static
    {
        $this->teacher = $teacher;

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

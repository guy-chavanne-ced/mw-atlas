<?php

namespace App\Entity;

use App\Entity\AccountingEstablishment;
use App\Repository\SchoolEstablishmentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SchoolEstablishmentRepository::class)]
class SchoolEstablishment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: School::class, inversedBy: 'schoolEstablishments')]
    private ?School $school = null;

    #[ORM\ManyToOne(targetEntity: AccountingEstablishment::class)]
    private ?AccountingEstablishment $establishment = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSchool(): ?School
    {
        return $this->school;
    }

    public function setSchool(?School $school): static
    {
        $this->school = $school;

        return $this;
    }

    public function getEstablishment(): ?AccountingEstablishment
    {
        return $this->establishment;
    }

    public function setEstablishment(?AccountingEstablishment $establishment): static
    {
        $this->establishment = $establishment;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\ApprenticeshipPeriodRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ApprenticeshipPeriodRepository::class)]
class ApprenticeshipPeriod
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'apprenticeshipPeriods')]
    private ?Apprenticeship $apprenticeship = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $stopAt = null;

    #[ORM\ManyToMany(targetEntity: Year::class)]
    private Collection $years;

    public function __construct()
    {
        $this->years = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getApprenticeship(): ?Apprenticeship
    {
        return $this->apprenticeship;
    }

    public function setApprenticeship(?Apprenticeship $apprenticeship): static
    {
        $this->apprenticeship = $apprenticeship;

        return $this;
    }

    public function getStartAt(): ?\DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(\DateTimeImmutable $startAt): static
    {
        $this->startAt = $startAt;

        return $this;
    }

    public function getStopAt(): ?\DateTimeImmutable
    {
        return $this->stopAt;
    }

    public function setStopAt(?\DateTimeImmutable $stopAt): static
    {
        $this->stopAt = $stopAt;

        return $this;
    }

    /**
     * @return Collection<int, Year>
     */
    public function getYears(): Collection
    {
        return $this->years;
    }

    public function addYear(Year $year): static
    {
        if (!$this->years->contains($year)) {
            $this->years->add($year);
        }

        return $this;
    }

    public function removeYear(Year $year): static
    {
        $this->years->removeElement($year);

        return $this;
    }
}

<?php

namespace App\Entity\Igor;

use App\Entity\Apprenticeship;
use App\Entity\Student;
use App\Entity\Year;
use App\Repository\Igor\RegistrationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RegistrationRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Registration
{
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ClassGroup $classgroup = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $stopAt = null;

    #[ORM\Column(length: 255)]
    private ?string $situation = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $exitReason = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $exitAt = null;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    private ?array $linkedRegistrations = [];

    #[ORM\ManyToMany(targetEntity: Year::class)]
    private Collection $years;

    #[ORM\ManyToOne(inversedBy: 'registrations')]
    private ?Apprenticeship $apprenticeship = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    public function __construct()
    {
        $this->years = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string)$this->id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getClassgroup(): ?ClassGroup
    {
        return $this->classgroup;
    }

    public function setClassgroup(?ClassGroup $classgroup): static
    {
        $this->classgroup = $classgroup;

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

    public function getSituation(): ?string
    {
        return $this->situation;
    }

    public function setSituation(string $situation): static
    {
        $this->situation = $situation;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getExitReason(): ?string
    {
        return $this->exitReason;
    }

    public function setExitReason(?string $exitReason): static
    {
        $this->exitReason = $exitReason;

        return $this;
    }

    public function getExitAt(): ?\DateTimeImmutable
    {
        return $this->exitAt;
    }

    public function setExitAt(?\DateTimeImmutable $exitAt): static
    {
        $this->exitAt = $exitAt;

        return $this;
    }

    public function isToSync(): ?bool
    {
        return $this->toSync;
    }

    public function setToSync(bool $toSync): static
    {
        $this->toSync = $toSync;

        return $this;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(string $igorUid): static
    {
        $this->igorUid = $igorUid;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getLinkedRegistrations(): ?array
    {
        return $this->linkedRegistrations;
    }

    public function setLinkedRegistrations(?array $linkedRegistrations): static
    {
        $this->linkedRegistrations = $linkedRegistrations;

        return $this;
    }

    public function addLinkedRegistration(int $linkedRegistration): static
    {
        !in_array($linkedRegistration, $this->linkedRegistrations)
        && $this->linkedRegistrations [] = $linkedRegistration;

        return $this;
    }

    /**
     * @return Collection<int, Year>
     */
    public function getYears(): Collection
    {
        return $this->years;
    }

    public function setYears(array $years): static
    {
        $this->years = new ArrayCollection($years);
        return $this;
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

    public function getApprenticeship(): ?Apprenticeship
    {
        return $this->apprenticeship;
    }

    public function setApprenticeship(?Apprenticeship $apprenticeship): static
    {
        $this->apprenticeship = $apprenticeship;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }
}

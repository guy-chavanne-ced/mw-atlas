<?php

namespace App\Entity;

use App\Entity\Hp\HpApprenticeship;
use App\Entity\Igor\Registration;
use App\Repository\ApprenticeshipRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ApprenticeshipRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Apprenticeship
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\ManyToOne(inversedBy: 'apprenticeships')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Company $company = null;

    #[ORM\ManyToOne(inversedBy: 'apprenticeships')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tutor $tutor = null;

    #[ORM\OneToMany(mappedBy: 'apprenticeship', targetEntity: Registration::class)]
    private Collection $registrations;

    #[ORM\OneToMany(
        mappedBy: 'apprenticeship',
        targetEntity: HpApprenticeship::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\OneToMany(mappedBy: 'apprenticeship', targetEntity: ApprenticeshipPeriod::class)]
    private Collection $apprenticeshipPeriods;

    #[ORM\ManyToOne(inversedBy: 'apprenticeships')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    public function __construct()
    {
        $this->registrations = new ArrayCollection();
        $this->years = new ArrayCollection();
        $this->apprenticeshipPeriods = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function getTutor(): ?Tutor
    {
        return $this->tutor;
    }

    public function setTutor(?Tutor $tutor): static
    {
        $this->tutor = $tutor;

        return $this;
    }

    /**
     * @return Collection<int, Registration>
     */
    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    public function addRegistration(Registration $registration): static
    {
        if (!$this->registrations->contains($registration)) {
            $this->registrations->add($registration);
            $registration->setApprenticeship($this);
        }

        return $this;
    }

    public function removeRegistration(Registration $registration): static
    {
        if ($this->registrations->removeElement($registration)) {
            // set the owning side to null (unless already changed)
            if ($registration->getApprenticeship() === $this) {
                $registration->setApprenticeship(null);
            }
        }

        return $this;
    }

    public function getHpObjects(): Collection
    {
        return $this->hpObjects;
    }

    public function getHpObject(Year $year): ?HpApprenticeship
    {
        return $this->hpObjects->filter(
            fn(HpApprenticeship $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpApprenticeship $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setApprenticeship($this);
        }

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

    public function isInIgor(): bool
    {
        return $this->inIgor;
    }

    public function setInIgor(bool $inIgor): static
    {
        $this->inIgor = $inIgor;
        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpApprenticeship $hpObject) => $hpObject->getYear() === $year && $hpObject->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }

    /**
     * @return Collection<int, ApprenticeshipPeriod>
     */
    public function getApprenticeshipPeriods(): Collection
    {
        return $this->apprenticeshipPeriods;
    }

    public function addApprenticeshipPeriod(ApprenticeshipPeriod $apprenticeshipPeriod): static
    {
        if (!$this->apprenticeshipPeriods->contains($apprenticeshipPeriod)) {
            $this->apprenticeshipPeriods->add($apprenticeshipPeriod);
            $apprenticeshipPeriod->setApprenticeship($this);
        }

        return $this;
    }

    public function removeApprenticeshipPeriod(ApprenticeshipPeriod $apprenticeshipPeriod): static
    {
        if ($this->apprenticeshipPeriods->removeElement($apprenticeshipPeriod)) {
            // set the owning side to null (unless already changed)
            if ($apprenticeshipPeriod->getApprenticeship() === $this) {
                $apprenticeshipPeriod->setApprenticeship(null);
            }
        }

        return $this;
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
}

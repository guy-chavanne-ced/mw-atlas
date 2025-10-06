<?php

namespace App\Entity;

use App\Entity\Hp\HpTutor;
use App\Repository\TutorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: TutorRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Tutor
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\OneToMany(mappedBy: 'tutor', targetEntity: Apprenticeship::class)]
    private Collection $apprenticeships;

    #[ORM\OneToMany(
        mappedBy: 'tutor',
        targetEntity: HpTutor::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    public function __construct()
    {
        $this->apprenticeships = new ArrayCollection();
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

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

    /**
     * @return Collection<int, Apprenticeship>
     */
    public function getApprenticeships(): Collection
    {
        return $this->apprenticeships;
    }

    public function addApprenticeship(Apprenticeship $apprenticeship): static
    {
        if (!$this->apprenticeships->contains($apprenticeship)) {
            $this->apprenticeships->add($apprenticeship);
            $apprenticeship->setTutor($this);
        }

        return $this;
    }

    public function removeApprenticeship(Apprenticeship $apprenticeship): static
    {
        if ($this->apprenticeships->removeElement($apprenticeship)) {
            // set the owning side to null (unless already changed)
            if ($apprenticeship->getTutor() === $this) {
                $apprenticeship->setTutor(null);
            }
        }

        return $this;
    }

    public function getHpObjects(): Collection
    {
        return $this->hpObjects;
    }

    public function getHpObject(Year $year): ?HpTutor
    {
        return $this->hpObjects->filter(
            fn(HpTutor $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpTutor $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setTutor($this);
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
            fn($key, HpTutor $hpObject) => $hpObject->getYear() === $year && $hpObject->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }
}

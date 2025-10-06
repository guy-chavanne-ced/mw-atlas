<?php

namespace App\Entity;

use App\Entity\Hp\HpCompany;
use App\Repository\CompanyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: CompanyRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Company
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $siret = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\OneToMany(mappedBy: 'company', targetEntity: Apprenticeship::class, orphanRemoval: true)]
    private Collection $apprenticeships;

    #[ORM\OneToMany(
        mappedBy: 'company',
        targetEntity: HpCompany::class,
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

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(?string $siret): static
    {
        $this->siret = $siret;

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

    /** @return Collection<int, Apprenticeship> */
    public function getApprenticeships(): Collection
    {
        return $this->apprenticeships;
    }

    public function addApprenticeship(Apprenticeship $apprenticeship): self
    {
        if (!$this->apprenticeships->contains($apprenticeship)) {
            $this->apprenticeships->add($apprenticeship);
            $apprenticeship->setCompany($this);
        }

        return $this;
    }

    public function removeApprenticeship(Apprenticeship $apprenticeship): self
    {
        if ($this->apprenticeships->removeElement($apprenticeship)) {
            // set the owning side to null (unless already changed)
            if ($apprenticeship->getCompany() === $this) {
                $apprenticeship->setCompany(null);
            }
        }

        return $this;
    }

    public function getHpObjects(): Collection
    {
        return $this->hpObjects;
    }

    public function getHpObject(Year $year): ?HpCompany
    {
        return $this->hpObjects->filter(
            fn(HpCompany $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpCompany $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setCompany($this);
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
            fn($key, HpCompany $hpObject) => $hpObject->getYear() === $year && $hpObject->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }
}

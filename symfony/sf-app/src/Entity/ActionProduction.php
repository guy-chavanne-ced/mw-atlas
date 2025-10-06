<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\ApLink;
use App\Repository\ActionProductionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    formats: ['json' => ['application/json']],
    normalizationContext: ['groups' => ['action-production:read']],
)]
#[ORM\Entity(repositoryClass: ActionProductionRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
#[ORM\Index(columns: ['action_production_code'], name: "code_idx")]
class ActionProduction
{
    use TimestampableEntity;

    #[Groups(['action-production:read'])]
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $hpCode = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $igorUid = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $actionProductionCode = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $actionProductionGroup = null;

    #[Groups(['action-production:read'])]
    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorShortName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorLongName = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $stopAt = null;

    #[ORM\OneToMany(mappedBy: "actionProduction", targetEntity: Td::class)]
    private ?Collection $tds;

    #[ORM\OneToOne(mappedBy: "actionProduction", targetEntity: Promotion::class)]
    private ?Promotion $promotion;

    #[ORM\Column(options: ["default" => true])]
    private ?bool $inIgor = true;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $isPublic = null;

    #[ORM\OneToMany(mappedBy: 'sharedAp', targetEntity: ApLink::class, orphanRemoval: true)]
    private Collection $apLinks;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorStatus = null;

    #[ORM\OneToMany(mappedBy: 'actionProduction', targetEntity: Coordinator::class, orphanRemoval: true)]
    private Collection $coordinators;

    #[ORM\ManyToOne]
    private ?TrainingPeriod $trainingPeriod = null;

    public function __construct()
    {
        $this->apLinks = new ArrayCollection();
        $this->coordinators = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHpCode(): string
    {
        return $this->hpCode;
    }

    public function setHpCode(string $hpCode): static
    {
        $this->hpCode = $hpCode;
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

    public function getActionProductionCode(): ?string
    {
        return $this->actionProductionCode;
    }

    public function setActionProductionCode(string $actionProductionCode): static
    {
        $this->actionProductionCode = $actionProductionCode;
        return $this;
    }

    public function getActionProductionGroup(): ?string
    {
        return $this->actionProductionGroup;
    }

    public function setActionProductionGroup(string $actionProductionGroup): static
    {
        $this->actionProductionGroup = $actionProductionGroup;
        return $this;
    }

    public function getIgorShortName(): ?string
    {
        return $this->igorShortName;
    }

    public function setIgorShortName(string $igorShortName): static
    {
        $this->igorShortName = $igorShortName;
        return $this;
    }

    public function getIgorLongName(): ?string
    {
        return $this->igorLongName;
    }

    public function setIgorLongName(string $igorLongName): static
    {
        $this->igorLongName = $igorLongName;
        return $this;
    }

    public function getStartAt(): ?\DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(?\DateTimeImmutable $startAt): static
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

    public function getTds(): ?Collection
    {
        return $this->tds;
    }

    public function setTds(?Collection $tds): void
    {
        $this->tds = $tds;
    }

    public function getPromotion(): ?Promotion
    {
        return $this->promotion;
    }

    public function setPromotion(?Promotion $promotion): void
    {
        $this->promotion = $promotion;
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

    public function isIsPublic(): bool
    {
        return $this->isPublic;
    }

    public function setIsPublic(bool $isPublic): static
    {
        $this->isPublic = $isPublic;

        return $this;
    }

    public function getIgorStatus(): ?string
    {
        return $this->igorStatus;
    }

    public function setIgorStatus(?string $igorStatus): static
    {
        $this->igorStatus = $igorStatus;

        return $this;
    }

    /**
     * @return Collection<int, ApLink>
     */
    public function getApLinks(): Collection
    {
        return $this->apLinks;
    }

    /**
     * @return Collection<int, Coordinator>
     */
    public function getCoordinators(Year $year = null): Collection
    {
        $coordinators = $this->coordinators;
        if ($year) {
            $coordinators = $this->coordinators->filter(
                function (Coordinator $coordinator) use ($year) {
                    return $coordinator->getYear() === $year;
                }
            );
        }
        return $coordinators;
    }

    public function addCoordinator(Coordinator $coordinator): static
    {
        if (!$this->coordinators->contains($coordinator)) {
            $this->coordinators->add($coordinator);
            $coordinator->setActionProduction($this);
        }

        return $this;
    }

    public function removeCoordinator(Coordinator $coordinator): static
    {
        if ($this->coordinators->removeElement($coordinator)) {
            // set the owning side to null (unless already changed)
            if ($coordinator->getActionProduction() === $this) {
                $coordinator->setActionProduction(null);
            }
        }

        return $this;
    }

    public function getTrainingPeriod(): ?TrainingPeriod
    {
        return $this->trainingPeriod;
    }

    public function setTrainingPeriod(?TrainingPeriod $trainingPeriod): static
    {
        $this->trainingPeriod = $trainingPeriod;

        return $this;
    }
}

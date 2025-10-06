<?php

namespace App\Entity;

use App\Entity\Igor\Brand;
use App\Entity\Igor\Region;
use App\Repository\TrainingPeriodRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrainingPeriodRepository::class)]
class TrainingPeriod
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $track = null;

    #[ORM\Column(length: 255)]
    private ?string $cycle = null;

    #[ORM\Column(options: ["default" => true])]
    private ?bool $inIgor = true;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Brand $brand = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Region $region = null;

    #[ORM\OneToMany(mappedBy: 'trainingPeriod', targetEntity: TrainingPeriodYear::class, cascade: [
        'persist',
        'remove'
    ])]
    private Collection $trainingPeriodYears;

    #[ORM\OneToOne(mappedBy: 'trainingPeriod', cascade: ['persist', 'remove'])]
    private ?Learning360TrainingPeriod $learning360TrainingPeriod = null;

    #[ORM\OneToMany(mappedBy: 'trainingPeriod', targetEntity: ActionProduction::class, cascade: ['persist', 'remove'])]
    private Collection $actionProductions;

    public function __construct()
    {
        $this->actionProductions = new ArrayCollection();
        $this->trainingPeriodYears = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string)$this->getid() ?? '';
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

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

    public function getTrack(): ?string
    {
        return $this->track;
    }

    public function setTrack(string $track): static
    {
        $this->track = $track;

        return $this;
    }

    public function getCycle(): ?string
    {
        return $this->cycle;
    }

    public function setCycle(string $cycle): static
    {
        $this->cycle = $cycle;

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

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getLearning360Object(): ?Learning360TrainingPeriod
    {
        return $this->learning360TrainingPeriod;
    }

    public function setLearning360TrainingPeriod(?Learning360TrainingPeriod $learning360TrainingPeriod): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360TrainingPeriod === null && $this->learning360TrainingPeriod !== null) {
            $this->learning360TrainingPeriod->setTrainingPeriod(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360TrainingPeriod !== null && $learning360TrainingPeriod->getTrainingPeriod() !== $this) {
            $learning360TrainingPeriod->setTrainingPeriod($this);
        }

        $this->learning360TrainingPeriod = $learning360TrainingPeriod;

        return $this;
    }

    /**
     * @return Collection<int, TrainingPeriodYear>
     */
    public function getTrainingPeriodYears(): Collection
    {
        return $this->trainingPeriodYears;
    }

    public function addTrainingPeriodYear(TrainingPeriodYear $trainingPeriodYear): static
    {
        if (!$this->trainingPeriodYears->contains($trainingPeriodYear)) {
            $this->trainingPeriodYears->add($trainingPeriodYear);
            $trainingPeriodYear->setTrainingPeriod($this);
        }

        return $this;
    }

    public function removeTrainingPeriodYear(TrainingPeriodYear $trainingPeriodYear): static
    {
        if ($this->trainingPeriodYears->removeElement($trainingPeriodYear)) {
            // set the owning side to null (unless already changed)
            if ($trainingPeriodYear->getTrainingPeriod() === $this) {
                $trainingPeriodYear->setTrainingPeriod(null);
            }
        }

        return $this;
    }

    public function getLearning360TrainingPeriod(): ?Learning360TrainingPeriod
    {
        return $this->learning360TrainingPeriod;
    }

    public function setLearning360Object(?Learning360TrainingPeriod $learning360TrainingPeriod): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360TrainingPeriod === null && $this->learning360TrainingPeriod !== null) {
            $this->learning360TrainingPeriod->setTrainingPeriod(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360TrainingPeriod !== null && $learning360TrainingPeriod->getTrainingPeriod() !== $this) {
            $learning360TrainingPeriod->setTrainingPeriod($this);
        }

        $this->learning360TrainingPeriod = $learning360TrainingPeriod;

        return $this;
    }

    public function getIdParent(): string
    {
        return 'TODO';
    }

    /**
     * @return Collection<int, ActionProduction>
     */
    public function getActionProductions(): Collection
    {
        return $this->actionProductions;
    }

    public function addActionProduction(ActionProduction $actionProduction): static
    {
        if (!$this->actionProductions->contains($actionProduction)) {
            $this->actionProductions->add($actionProduction);
            $actionProduction->setTrainingPeriod($this);
        }

        return $this;
    }

    public function removeActionProduction(ActionProduction $actionProduction): static
    {
        if ($this->actionProductions->removeElement($actionProduction)) {
            // set the owning side to null (unless already changed)
            if ($actionProduction->getTrainingPeriod() === $this) {
                $actionProduction->setTrainingPeriod(null);
            }
        }

        return $this;
    }
}

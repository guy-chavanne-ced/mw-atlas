<?php

namespace App\Entity\Igor;

use App\Entity\Learning360Region;
use App\Entity\School;
use App\Entity\TrainingPeriod;
use App\Repository\Igor\RegionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: RegionRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Region
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorName = null;

    #[ORM\OneToOne(inversedBy: 'region', cascade: ['persist', 'remove'])]
    private ?Campus $campus = null;

    #[ORM\OneToMany(mappedBy: 'region', targetEntity: School::class)]
    private Collection $schools;

    #[ORM\OneToOne(mappedBy: 'region', cascade: ['persist', 'remove'])]
    private ?Learning360Region $learning360Region = null;

    #[ORM\OneToMany(mappedBy: 'region', targetEntity: TrainingPeriod::class)]
    private Collection $trainingPeriods;

    public function __construct()
    {
        $this->schools = new ArrayCollection();
        $this->trainingPeriods = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getIgorName() ?: 'empty Region';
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

    public function getIgorName(): ?string
    {
        return $this->igorName;
    }

    public function setIgorName(string $igorName): static
    {
        $this->igorName = $igorName;
        return $this;
    }

    public function getCampus(): ?Campus
    {
        return $this->campus;
    }

    public function setCampus(?Campus $campus): static
    {
        $this->campus = $campus;

        return $this;
    }

    public function getSchools(): Collection
    {
        return $this->schools;
    }

    public function getLearning360Region(): ?Learning360Region
    {
        return $this->learning360Region;
    }

    public function setLearning360Region(?Learning360Region $learning360Region): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360Region === null && $this->learning360Region !== null) {
            $this->learning360Region->setRegion(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360Region !== null && $learning360Region->getRegion() !== $this) {
            $learning360Region->setRegion($this);
        }

        $this->learning360Region = $learning360Region;

        return $this;
    }

    /**
     * @return Collection<int, TrainingPeriod>
     */
    public function getTrainingPeriods(): Collection
    {
        return $this->trainingPeriods;
    }

    public function addTrainingPeriod(TrainingPeriod $trainingPeriod): static
    {
        if (!$this->trainingPeriods->contains($trainingPeriod)) {
            $this->trainingPeriods->add($trainingPeriod);
            $trainingPeriod->setRegion($this);
        }

        return $this;
    }

    public function removeTrainingPeriod(TrainingPeriod $trainingPeriod): static
    {
        if ($this->trainingPeriods->removeElement($trainingPeriod)) {
            if ($trainingPeriod->getRegion() === $this) {
                $trainingPeriod->setRegion(null);
            }
        }

        return $this;
    }
}

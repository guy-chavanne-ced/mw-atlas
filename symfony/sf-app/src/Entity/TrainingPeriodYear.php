<?php

namespace App\Entity;

use App\Repository\TrainingPeriodYearRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrainingPeriodYearRepository::class)]
#[ORM\Table(name: 'training_period_year')]
class TrainingPeriodYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TrainingPeriod::class, inversedBy: 'trainingPeriodYears')]
    #[ORM\JoinColumn(name: 'training_period_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?TrainingPeriod $trainingPeriod = null;

    #[ORM\ManyToOne(targetEntity: Year::class)]
    #[ORM\JoinColumn(name: 'year_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Year $year = null;

    public function getId(): ?int
    {
        return $this->id;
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

<?php

namespace App\Entity;

use App\Repository\Learning360\Learning360TrainingPeriodRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360TrainingPeriodRepository::class)]
class Learning360TrainingPeriod extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360TrainingPeriod', cascade: ['persist', 'remove'])]
    private ?TrainingPeriod $trainingPeriod = null;


    public function getTrainingPeriod(): ?TrainingPeriod
    {
        return $this->trainingPeriod;
    }

    public function setTrainingPeriod(?TrainingPeriod $trainingPeriod): static
    {
        $this->trainingPeriod = $trainingPeriod;

        return $this;
    }

    public function getIdParent(): string
    {
        return 'TODO';
    }
}

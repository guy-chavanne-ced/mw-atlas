<?php

namespace App\Entity;

use App\Entity\Hp\Promotion;
use App\Repository\Learning360\Learning360PromotionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360PromotionRepository::class)]
class Learning360Promotion extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360Promotion', cascade: ['persist', 'remove'])]
    private ?Promotion $promotion = null;


    public function getPromotion(): ?Promotion
    {
        return $this->promotion;
    }

    public function setPromotion(?Promotion $promotion): static
    {
        $this->promotion = $promotion;

        return $this;
    }

    public function getIdParent(): string
    {
        return $this->getPromotion()->getActionProduction()->getTrainingPeriod()->getLearning360Object(
        )->getLearning360Uid();
    }
}

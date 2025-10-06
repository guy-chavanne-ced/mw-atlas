<?php

namespace App\Entity\Hp;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpPartition extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpPartitions')]
    #[ORM\JoinColumn(nullable: true)]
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
}

<?php

namespace App\Entity\Hp;

use App\Entity\Apprenticeship;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpApprenticeship extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Apprenticeship $apprenticeship = null;

    public function getApprenticeship(): ?Apprenticeship
    {
        return $this->apprenticeship;
    }

    public function setApprenticeship(?Apprenticeship $apprenticeship): static
    {
        $this->apprenticeship = $apprenticeship;

        return $this;
    }
}

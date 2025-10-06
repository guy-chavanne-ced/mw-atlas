<?php

namespace App\Entity\Hp;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpTd extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Td $td = null;

    public function getTd(): ?Td
    {
        return $this->td;
    }

    public function setTd(?Td $td): static
    {
        $this->td = $td;

        return $this;
    }
}

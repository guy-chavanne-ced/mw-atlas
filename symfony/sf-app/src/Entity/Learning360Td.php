<?php

namespace App\Entity;

use App\Entity\Hp\Td;
use App\Repository\Learning360TdRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360TdRepository::class)]
class Learning360Td extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360Td', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Td $Td = null;


    public function getTd(): ?Td
    {
        return $this->Td;
    }

    public function setTd(?Td $Td): self
    {
        $this->Td = $Td;

        return $this;
    }
}

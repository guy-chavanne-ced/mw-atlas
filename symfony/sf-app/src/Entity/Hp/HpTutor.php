<?php

namespace App\Entity\Hp;

use App\Entity\Tutor;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpTutor extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Tutor $tutor = null;

    public function getTutor(): ?Tutor
    {
        return $this->tutor;
    }

    public function setTutor(?Tutor $tutor): static
    {
        $this->tutor = $tutor;

        return $this;
    }
}

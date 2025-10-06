<?php

namespace App\Entity\Hp;

use App\Entity\Igor\Classroom;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpClassroom extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Classroom $classroom = null;

    public function getClassroom(): ?Classroom
    {
        return $this->classroom;
    }

    public function setClassroom(?Classroom $classroom): static
    {
        $this->classroom = $classroom;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Learning360SchoolTeacher extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360SchoolTeacher', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?School $School = null;


    public function getSchool(): ?School
    {
        return $this->School;
    }

    public function setSchool(?School $School): static
    {
        $this->School = $School;

        return $this;
    }
}

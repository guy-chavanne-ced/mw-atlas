<?php

namespace App\Entity;

use App\Repository\Learning360\Learning360SchoolRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360SchoolRepository::class)]
class Learning360School extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360School', cascade: ['persist', 'remove'])]
    private ?School $school = null;


    public function getSchool(): ?School
    {
        return $this->school;
    }

    public function setSchool(?School $school): static
    {
        $this->school = $school;

        return $this;
    }
}

<?php

namespace App\Entity\Hp;

use App\Entity\Teacher;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpTeacher extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Teacher $teacher = null;

    public function getTeacher(): ?Teacher
    {
        return $this->teacher;
    }

    public function setTeacher(?Teacher $teacher): static
    {
        $this->teacher = $teacher;

        return $this;
    }
}

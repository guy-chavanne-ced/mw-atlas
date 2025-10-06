<?php

namespace App\Entity;

use App\Entity\Teacher;
use App\Repository\Learning360\Learning360GroupTeacherRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360GroupTeacherRepository::class)]
class Learning360GroupTeacher extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360GroupTeacher', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Teacher $teacher = null;

    public function getTeacher(): ?Teacher
    {
        return $this->teacher;
    }

    public function setTeacher(?Teacher $teacher): self
    {
        $this->teacher = $teacher;
        return $this;
    }
}

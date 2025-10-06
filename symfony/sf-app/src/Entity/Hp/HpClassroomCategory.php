<?php

namespace App\Entity\Hp;

use App\Entity\Igor\ClassroomCategory;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpClassroomCategory extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?ClassroomCategory $classroomCategory = null;

    public function getClassroomCategory(): ?ClassroomCategory
    {
        return $this->classroomCategory;
    }

    public function setClassroomCategory(?ClassroomCategory $classroomCategory): static
    {
        $this->classroomCategory = $classroomCategory;

        return $this;
    }
}

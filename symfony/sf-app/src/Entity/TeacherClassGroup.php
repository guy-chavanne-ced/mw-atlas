<?php

namespace App\Entity;

use App\Entity\Igor\ClassGroup;
use App\Repository\TeacherClassGroupRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: TeacherClassGroupRepository::class)]
#[UniqueEntity(fields: ['teacher', 'classGroup', 'year'])]
class TeacherClassGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'teacher_id', referencedColumnName: 'id', nullable: false)]
    private ?Teacher $teacher = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'class_group_id', referencedColumnName: 'id', nullable: false)]
    private ?ClassGroup $classGroup = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'year_id', referencedColumnName: 'id', nullable: false)]
    private ?Year $year = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTeacher(): ?Teacher
    {
        return $this->teacher;
    }

    public function setTeacher(Teacher $teacher): static
    {
        $this->teacher = $teacher;

        return $this;
    }

    public function getClassGroup(): ?ClassGroup
    {
        return $this->classGroup;
    }

    public function setClassGroup(ClassGroup $classGroup): static
    {
        $this->classGroup = $classGroup;

        return $this;
    }

    public function getYear(): ?Year
    {
        return $this->year;
    }

    public function setYear(Year $year): static
    {
        $this->year = $year;

        return $this;
    }
}

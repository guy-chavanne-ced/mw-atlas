<?php

namespace App\Entity;

use App\Entity\Igor\Course;
use App\Repository\CourseErrorRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CourseErrorRepository::class)]
class CourseError
{
    #[Groups(['courses:errors:read'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'courseErrors')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Course $course = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\ManyToOne(inversedBy: 'courseErrors')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Error $error = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(?Course $course): static
    {
        $this->course = $course;

        return $this;
    }

    public function getError(): ?Error
    {
        return $this->error;
    }

    public function setError(?Error $error): static
    {
        $this->error = $error;

        return $this;
    }
}

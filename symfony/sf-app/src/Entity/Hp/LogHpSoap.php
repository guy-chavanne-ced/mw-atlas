<?php

namespace App\Entity\Hp;

use App\Entity\Apprenticeship;
use App\Entity\Company;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Entity\Igor\Course;
use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Tutor;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class LogHpSoap
{
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $message = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Teacher $teacher = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Td $td = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Promotion $promotion = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Classroom $classroom = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?ClassroomCategory $classroomCategory = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Course $course = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Registration $registration = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Company $company = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Tutor $tutor = null;

    #[ORM\ManyToOne(inversedBy: 'logsHpSoap')]
    private ?Apprenticeship $apprenticeship = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt = new \DateTimeImmutable("now");
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getTeacher(): ?Teacher
    {
        return $this->teacher;
    }

    public function setTeacher(?Teacher $teacher): static
    {
        $this->teacher = $teacher;

        return $this;
    }

    public function getTd(): ?Td
    {
        return $this->td;
    }

    public function setTd(?Td $td): static
    {
        $this->td = $td;

        return $this;
    }

    public function getPromotion(): ?Promotion
    {
        return $this->promotion;
    }

    public function setPromotion(?Promotion $promotion): static
    {
        $this->promotion = $promotion;

        return $this;
    }

    public function getClassroom(): ?Classroom
    {
        return $this->classroom;
    }

    public function setClassroom(?Classroom $classroom): static
    {
        $this->classroom = $classroom;

        return $this;
    }

    public function getClassroomCategory(): ?ClassroomCategory
    {
        return $this->classroomCategory;
    }

    public function setClassroomCategory(?ClassroomCategory $classroomCategory): static
    {
        $this->classroomCategory = $classroomCategory;

        return $this;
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

    public function getRegistration(): ?Registration
    {
        return $this->registration;
    }

    public function setRegistration(?Registration $registration): static
    {
        $this->registration = $registration;

        return $this;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function getTutor(): ?Tutor
    {
        return $this->tutor;
    }

    public function setTutor(?Tutor $tutor): static
    {
        $this->tutor = $tutor;

        return $this;
    }

    public function getApprenticeship(): ?Apprenticeship
    {
        return $this->apprenticeship;
    }

    public function setApprenticeship(?Apprenticeship $apprenticeship): static
    {
        $this->apprenticeship = $apprenticeship;

        return $this;
    }
}

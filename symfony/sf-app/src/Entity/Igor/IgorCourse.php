<?php

namespace App\Entity\Igor;

use App\Repository\Igor\IgorCourseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IgorCourseRepository::class)]
class IgorCourse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $startAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $stopAt = null;

    #[ORM\Column(length: 255)]
    private ?string $actionProductionCode = null;

    #[ORM\Column(length: 255)]
    private ?string $groupNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $activityType = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $contractIgorUid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $amendmentContractNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $teacherName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $courseModule = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $usr = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $classroomIgorUids = null;

    #[ORM\OneToOne(inversedBy: 'igorCourse', cascade: ['persist', 'remove'])]
    private ?Course $course = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(string $igorUid): static
    {
        $this->igorUid = $igorUid;

        return $this;
    }

    public function getStartAt(): ?\DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(\DateTimeImmutable $startAt): static
    {
        $this->startAt = $startAt;

        return $this;
    }

    public function getStopAt(): ?\DateTimeImmutable
    {
        return $this->stopAt;
    }

    public function setStopAt(\DateTimeImmutable $stopAt): static
    {
        $this->stopAt = $stopAt;

        return $this;
    }

    public function getActionProductionCode(): ?string
    {
        return $this->actionProductionCode;
    }

    public function setActionProductionCode(string $actionProductionCode): static
    {
        $this->actionProductionCode = $actionProductionCode;

        return $this;
    }

    public function getGroupNumber(): ?string
    {
        return $this->groupNumber;
    }

    public function setGroupNumber(string $groupNumber): static
    {
        $this->groupNumber = $groupNumber;

        return $this;
    }

    public function getActivityType(): ?string
    {
        return $this->activityType;
    }

    public function setActivityType(?string $activityType): static
    {
        $this->activityType = $activityType;

        return $this;
    }

    public function getContractIgorUid(): ?string
    {
        return $this->contractIgorUid;
    }

    public function setContractIgorUid(?string $contractIgorUid): static
    {
        $this->contractIgorUid = $contractIgorUid;

        return $this;
    }

    public function getAmendmentContractNumber(): ?string
    {
        return $this->amendmentContractNumber;
    }

    public function setAmendmentContractNumber(?string $amendmentContractNumber): static
    {
        $this->amendmentContractNumber = $amendmentContractNumber;

        return $this;
    }

    public function getTeacherName(): ?string
    {
        return $this->teacherName;
    }

    public function setTeacherName(?string $teacherName): static
    {
        $this->teacherName = $teacherName;

        return $this;
    }

    public function getCourseModule(): ?string
    {
        return $this->courseModule;
    }

    public function setCourseModule(?string $courseModule): static
    {
        $this->courseModule = $courseModule;

        return $this;
    }

    public function getUsr(): ?string
    {
        return $this->usr;
    }

    public function setUsr(?string $usr): static
    {
        $this->usr = $usr;

        return $this;
    }

    public function getClassroomIgorUids(): ?string
    {
        return $this->classroomIgorUids;
    }

    public function setClassroomIgorUids(?string $classroomIgorUids): static
    {
        $this->classroomIgorUids = $classroomIgorUids;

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
}

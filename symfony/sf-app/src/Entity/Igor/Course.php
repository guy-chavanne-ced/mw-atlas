<?php

namespace App\Entity\Igor;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\ContractLine;
use App\Entity\CourseError;
use App\Entity\Hp\LogCourseHpSync;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Teacher;
use App\Entity\Week;
use App\Repository\Igor\CourseRepository;
use App\State\CourseErrorProvider;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Delete;

#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(),
        new Put(),
        new Patch(),
        new Delete(),

        new GetCollection(
            uriTemplate: '/courses_errors',
            normalizationContext: ['groups' => ['courses:errors:read']],
            provider: CourseErrorProvider::class,
        ),
    ]
)]
#[GetCollection(
    uriTemplate: '/courses_errors',
    normalizationContext: [
        'groups' => ['courses:errors:read']
    ],
    //    security: "is_granted('ROLE_FRONT_ANOMALIES')",
    provider: CourseErrorProvider::class
)]
#[ORM\Entity(repositoryClass: CourseRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
#[ORM\Index(columns: ['hp_uid'], name: "hpUid_idx")]
#[ORM\Index(columns: ['short_uniq_key', 'to_igor_delete'], name: "shortUniqKey_idx")]
class Course
{
    use TimestampableEntity;

    #[Groups(['courses:errors:read'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $hpUid = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $hpFatherUid = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startAt = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $stopAt = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\ManyToOne]
    private ?ContractLine $contractLine = null;

    #[ORM\Column(name:'contract_line_counter', type: Types::INTEGER, nullable: true)]
    private ?int $contractLineCounter = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Teacher $teacher = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\ManyToOne]
    private ?CourseModule $courseModule = null;

    #[ORM\ManyToMany(targetEntity: Classroom::class, fetch: 'EAGER')]
    private Collection $classrooms;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $activityType = null;

    #[ORM\ManyToOne]
    private ?Promotion $Promotion = null;

    #[ORM\ManyToOne]
    private ?Td $Td = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $hpUpdatedAt = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $hpFatherUpdatedAt = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $shortUniqKey = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $longUniqKey = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inHp = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toSync = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toIgorCreate = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toIgorUpdate = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toIgorDelete = false;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: LogCourseHpSync::class, orphanRemoval: true)]
    private Collection $logsCourseHpSync;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?LogCourseHpSync $lastLogCourseHpSync = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $owner = null;

    #[ORM\OneToMany(mappedBy: 'course', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $jsonDiag = null;

    #[ORM\Column(nullable: true)]
    private ?int $teacherCounter = null;

    #[ORM\Column(nullable: true)]
    private ?int $classgroupCounter = null;

    #[ORM\ManyToOne]
    private ?Week $week = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\OneToMany(mappedBy: 'course', targetEntity: CourseError::class, orphanRemoval: true)]
    private Collection $courseErrors;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $igorError = null;

    #[ORM\OneToOne(mappedBy: 'course', cascade: ['persist', 'remove'])]
    private ?IgorCourse $igorCourse = null;

    #[Groups(['courses:errors:read'])]
    private bool $isOnGeneratedWeek;

    #[Groups(['courses:errors:read'])]
    private ?string $apCode;

    #[Groups(['courses:errors:read'])]
    private ?string $groupNumber;

    #[ORM\Column(name: 'teams_link', type: Types::TEXT, nullable: true)]
    private ?string $teamsLink = null;

    #[ORM\Column(name: 'teams_meeting_id', type: Types::STRING, length: 255, nullable: true)]
    private ?string $teamsMeetingId = null;

    #[ORM\Column(name: 'teams_sent_date', type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $teamsSentDate = null;

    #[ORM\Column(name: 'teams_link_to_update', type: Types::BOOLEAN)]
    private ?bool $teamsLinkToUpdate = null;

    #[ORM\Column(name: 'teams_status', type: Types::STRING, nullable: true)]
    private ?string $teamsStatus = null;

    public function __construct()
    {
        $this->classrooms = new ArrayCollection();
        $this->logsCourseHpSync = new ArrayCollection();
        $this->logsHpSoap = new ArrayCollection();
        $this->courseErrors = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(?string $igorUid): static
    {
        $this->igorUid = $igorUid;

        return $this;
    }

    public function getHpUid(): ?string
    {
        return $this->hpUid;
    }

    public function setHpUid(?string $hpUid): static
    {
        $this->hpUid = $hpUid;

        return $this;
    }

    public function getHpFatherUid(): ?string
    {
        return $this->hpFatherUid;
    }

    public function setHpFatherUid(?string $hpFatherUid): static
    {
        $this->hpFatherUid = $hpFatherUid;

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

    public function getContractLine(): ?ContractLine
    {
        return $this->contractLine;
    }

    public function setContractLine(?ContractLine $contractLine): static
    {
        $this->contractLine = $contractLine;

        return $this;
    }

    public function getContractLineCounter(): ?int
    {
        return $this->contractLineCounter;
    }

    public function setContractLineCounter(?int $contractLineCounter): static
    {
        $this->contractLineCounter = $contractLineCounter;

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

    public function getCourseModule(): ?CourseModule
    {
        return $this->courseModule;
    }

    public function setCourseModule(?CourseModule $courseModule): static
    {
        $this->courseModule = $courseModule;

        return $this;
    }

    public function getHpClassrooms(): array
    {
        $hpClassrooms = [];
        /** @var Classroom $classroom */
        foreach ($this->classrooms as $classroom) {
            $hpClassrooms[] = $classroom->getHpUid();
        }

        return $hpClassrooms;
    }

    public function getClassrooms(): Collection
    {
        return $this->classrooms;
    }

    public function addClassroom(Classroom $classroom): static
    {
        if (!$this->classrooms->contains($classroom)) {
            $this->classrooms->add($classroom);
        }

        return $this;
    }

    public function removeClassroom(Classroom $classroom): static
    {
        $this->classrooms->removeElement($classroom);

        return $this;
    }

    public function clearClassroom(): static
    {
        $this->classrooms = new ArrayCollection();

        return $this;
    }

    public function getIgorClassrooms(): array
    {
        $igorClassrooms = [];
        /** @var Classroom $classroom */
        foreach ($this->classrooms as $classroom) {
            $igorClassrooms[] = $classroom->getIgorUid();
        }

        return $igorClassrooms;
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

    public function getPromotion(): ?Promotion
    {
        return $this->Promotion;
    }

    public function setPromotion(?Promotion $Promotion): static
    {
        $this->Promotion = $Promotion;

        return $this;
    }

    public function getTd(): ?Td
    {
        return $this->Td;
    }

    public function setTd(?Td $Td): static
    {
        $this->Td = $Td;

        return $this;
    }

    public function getHpUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->hpUpdatedAt;
    }

    public function setHpUpdatedAt(?\DateTimeImmutable $hpUpdatedAt): static
    {
        $this->hpUpdatedAt = $hpUpdatedAt;

        return $this;
    }

    public function getHpFatherUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->hpFatherUpdatedAt;
    }

    public function setHpFatherUpdatedAt(?\DateTimeImmutable $hpFatherUpdatedAt): static
    {
        $this->hpFatherUpdatedAt = $hpFatherUpdatedAt;

        return $this;
    }

    public function getShortUniqKey(): string
    {
        return $this->shortUniqKey;
    }

    public function setShortUniqKey(string $shortUniqKey): static
    {
        $this->shortUniqKey = $shortUniqKey;

        return $this;
    }

    public function getLongUniqKey(): ?string
    {
        return $this->longUniqKey;
    }

    public function setLongUniqKey(?string $longUniqKey): static
    {
        $this->longUniqKey = $longUniqKey;

        return $this;
    }

    public function getStamp(): string
    {
        return
            $this->getTeacher()?->getId() . '.'
            . $this->getStartAt()?->format('Y-m-d') . '.'
            . $this->getClassGroup()?->getId() . '.'
            . $this->getCourseModule()?->getId();
    }

    public function isInIgor(): ?bool
    {
        return $this->inIgor;
    }

    public function setInIgor(?bool $inIgor): static
    {
        $this->inIgor = $inIgor;

        return $this;
    }

    public function isInHp(): ?bool
    {
        return $this->inHp;
    }

    public function setInHp(?bool $inHp): static
    {
        $this->inHp = $inHp;

        return $this;
    }

    public function isToSync(): ?bool
    {
        return $this->toSync;
    }

    public function setToSync(?bool $toSync): static
    {
        $this->toSync = $toSync;

        return $this;
    }

    public function isToIgorCreate(): ?bool
    {
        return $this->toIgorCreate;
    }

    public function setToIgorCreate(?bool $toIgorCreate): static
    {
        $this->toIgorCreate = $toIgorCreate;

        return $this;
    }

    public function isToIgorUpdate(): ?bool
    {
        return $this->toIgorUpdate;
    }

    public function setToIgorUpdate(?bool $toIgorUpdate): static
    {
        $this->toIgorUpdate = $toIgorUpdate;

        return $this;
    }

    public function isToIgorDelete(): ?bool
    {
        return $this->toIgorDelete;
    }

    public function setToIgorDelete(?bool $toIgorDelete): static
    {
        $this->toIgorDelete = $toIgorDelete;

        return $this;
    }

    public function getClassGroup(): ?ClassGroup
    {
        return $this->getPromotion() ?: $this->getTd();
    }

    public function getIgorDuration(): float
    {
        $diff = $this->stopAt->diff($this->startAt);
        return $diff->h + $diff->i / 60;
    }

    public function getIgorClassroomCategory(): ?string
    {
        return count($this->getClassrooms()) > 0
            ? strstr($this->getClassrooms()[0]->getClassroomCategory()?->getIgorUid(), '-', true)
            : null;
    }

    public function getIgorCampus(): ?string
    {
        return count($this->getClassrooms()) > 0
            ? $this->getClassrooms()[0]->getClassroomCategory()?->getBuilding()?->getCampus()?->getIgorName()
            : null;
    }

    /**
     * @return Collection<int, LogCourseHpSync>
     */
    public function getLogsCourseHpSync(): Collection
    {
        return $this->logsCourseHpSync;
    }

    public function addLogsCourseHpSync(LogCourseHpSync $logsCourseHpSync): static
    {
        $this->setLastLogCourseHpSync($logsCourseHpSync);

        if (!$this->logsCourseHpSync->contains($logsCourseHpSync)) {
            $this->logsCourseHpSync->add($logsCourseHpSync);
            $logsCourseHpSync->setCourse($this);
        }

        return $this;
    }

    public function removeLogsCourseHpSync(LogCourseHpSync $logsCourseHpSync): static
    {
        if ($this->logsCourseHpSync->removeElement($logsCourseHpSync)) {
            // set the owning side to null (unless already changed)
            if ($logsCourseHpSync->getCourse() === $this) {
                $logsCourseHpSync->setCourse(null);
            }
        }

        return $this;
    }

    public function getLastLogCourseHpSync(): ?LogCourseHpSync
    {
        return $this->lastLogCourseHpSync;
    }

    public function setLastLogCourseHpSync(?LogCourseHpSync $lastLogCourseHpSync): static
    {
        $this->lastLogCourseHpSync = $lastLogCourseHpSync;

        return $this;
    }

    public function getOwner(): ?string
    {
        return $this->owner;
    }

    public function setOwner(?string $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    /**
     * @return Collection<int, LogHpSoap>
     */
    public function getLogsHpSoap(): Collection
    {
        return $this->logsHpSoap;
    }

    public function addLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if (!$this->logsHpSoap->contains($logHpSoap)) {
            $this->logsHpSoap->add($logHpSoap);
            $logHpSoap->setCourse($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getCourse() === $this) {
                $logHpSoap->setCourse(null);
            }
        }

        return $this;
    }

    public function getJsonDiag(): ?string
    {
        return $this->jsonDiag;
    }

    public function setJsonDiag(?string $jsonDiag): static
    {
        $this->jsonDiag = $jsonDiag;

        return $this;
    }

    public function getTeacherCounter(): ?int
    {
        return $this->teacherCounter;
    }

    public function setTeacherCounter(?int $teacherCounter): static
    {
        $this->teacherCounter = $teacherCounter;

        return $this;
    }

    public function getClassgroupCounter(): ?int
    {
        return $this->classgroupCounter;
    }

    public function setClassgroupCounter(?int $classgroupCounter): static
    {
        $this->classgroupCounter = $classgroupCounter;

        return $this;
    }

    public function getWeek(): ?Week
    {
        return $this->week;
    }

    public function setWeek(?Week $week): static
    {
        $this->week = $week;

        return $this;
    }

    public function getIsOnGeneratedWeek(): ?bool
    {
        return $this->getClassGroup()?->isGeneratedWeek($this->week);
    }

    /**
     * @return Collection<int, CourseError>
     */
    public function getCourseErrors(): Collection
    {
        return $this->courseErrors;
    }

    public function addCourseError(CourseError $courseError): static
    {
        if (!$this->courseErrors->contains($courseError)) {
            $this->courseErrors->add($courseError);
            $courseError->setCourse($this);
        }

        return $this;
    }

    public function removeCourseError(CourseError $courseError): static
    {
        if ($this->courseErrors->removeElement($courseError)) {
            // set the owning side to null (unless already changed)
            if ($courseError->getCourse() === $this) {
                $courseError->setCourse(null);
            }
        }

        return $this;
    }

    public function getIgorError(): ?string
    {
        return $this->igorError;
    }

    public function setIgorError(?string $igorError): static
    {
        $this->igorError = $igorError;

        return $this;
    }

    public function getIgorCourse(): ?IgorCourse
    {
        return $this->igorCourse;
    }

    public function setIgorCourse(?IgorCourse $igorCourse): static
    {
        // unset the owning side of the relation if necessary
        if ($igorCourse === null && $this->igorCourse !== null) {
            $this->igorCourse->setCourse(null);
        }

        // set the owning side of the relation if necessary
        if ($igorCourse !== null && $igorCourse->getCourse() !== $this) {
            $igorCourse->setCourse($this);
        }

        $this->igorCourse = $igorCourse;

        return $this;
    }

    public function getApCode(): ?string
    {
        return $this->apCode;
    }

    public function setApCode(?string $apCode): static
    {
        $this->apCode = $apCode;

        return $this;
    }

    public function getGroupNumber(): ?string
    {
        return $this->groupNumber;
    }

    public function setGroupNumber(?string $groupNumber): static
    {
        $this->groupNumber = $groupNumber;

        return $this;
    }

    public function getTeamsLink(): ?string
    {
        return $this->teamsLink;
    }

    public function setTeamsLink(?string $teamsLink): static
    {
        $this->teamsLink = $teamsLink;

        return $this;
    }

    public function getTeamsMeetingId(): ?string
    {
        return $this->teamsMeetingId;
    }

    public function setTeamsMeetingId(?string $teamsMeetingId): static
    {
        $this->teamsMeetingId = $teamsMeetingId;

        return $this;
    }

    public function getTeamsSentDate(): ?\DateTimeInterface
    {
        return $this->teamsSentDate;
    }

    public function setTeamsSentDate(?\DateTimeInterface $teamsSentDate): static
    {
        $this->teamsSentDate = $teamsSentDate;

        return $this;
    }

    public function getTeamsLinkToUpdate(): ?bool
    {
        return $this->teamsLinkToUpdate;
    }

    public function setTeamsLinkToUpdate(bool $teamsLinkToUpdate): static
    {
        $this->teamsLinkToUpdate = $teamsLinkToUpdate;

        return $this;
    }

    public function getTeamsStatus(): ?string
    {
        return $this->teamsStatus;
    }

    public function setTeamsStatus(?string $teamsStatus): static
    {
        $this->teamsStatus = $teamsStatus;

        return $this;
    }

    //Check if Classrooms and AP are in the same campus
    public function checkCampus(): bool
    {
        $campusesIds = array_reduce(
            $this->classrooms->toArray(),
            function ($carry, Classroom $classroom) {
                !in_array($classroom->getClassroomCategory()?->getBuilding()->getCampus()?->getId(), $carry)
                && $carry[] = $classroom->getClassroomCategory()?->getBuilding()?->getCampus()?->getId();
                return $carry;
            },
            []
        );
        !in_array($this->getClassGroup()?->getCampus()?->getId(), $campusesIds)
        && $campusesIds[] = $this->getClassGroup()?->getCampus()?->getId();

        return count($campusesIds) < 2;
    }
}

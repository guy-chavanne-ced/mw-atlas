<?php

namespace App\Entity\Igor;

use App\Entity\Hp\HpClassroom;
use App\Entity\Hp\LogHpSoap;
use App\Entity\School;
use App\Entity\Year;
use App\Interface\InterfaceHpClassroom;
use App\Repository\Igor\ClassroomRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ClassroomRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Classroom implements InterfaceHpClassroom
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hpRewriteName = null;

    #[ORM\Column(nullable: true)]
    private ?int $capacity = null;

    #[ORM\Column(nullable: true)]
    private ?int $level = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?ClassroomCategory $classroomCategory = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $campus = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $error = false;

    #[ORM\OneToMany(mappedBy: 'classroom', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\OneToMany(
        mappedBy: 'classroom',
        targetEntity: HpClassroom::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\Column]
    private ?bool $toSync = null;

    public function __construct()
    {
        $this->logsHpSoap = new ArrayCollection();
        $this->hpObjects = new ArrayCollection();
    }

    public function getHpName(): string
    {
        return trim($this->getHpRewriteName()) . ' (' . $this->getHpCapacity() . ')';
    }

    public function getHpLongName(): string
    {
        return trim($this->getHpRewriteName());
    }

    public function getHpCode(): string
    {
        return $this->getIgorUid();
    }

    public function getHpIdentifier(): string
    {
        return $this->getIgorUid();
    }

    public function getHpSite(): ?string
    {
        return trim($this->getClassroomCategory()?->getBuilding()?->getIgorName());
    }

    public function getHpCapacity(): int
    {
        return $this->getCapacity();
    }

    public function getHpOptions(): array
    {
        $schools = $this->getClassroomCategory()?->getBuilding()?->getCampus()?->getRegion()?->getSchools() ?: [];

        $schoolLabels = [];
        /** @var School $school */
        foreach ($schools as $school) {
            $schoolLabels[] = vsprintf('%s %s', [
                $school->getBrand()->getIgorLongName(),
                $school->getRegion()?->getCampus()?->getHpName(),
            ]);
        }

        $schoolLabels = array_unique($schoolLabels);

        $this->getClassroomCategory()?->getBuilding()?->getCampus()?->getIgorName() === 'UPIL'
        && $schoolLabels = [];

        return [
            'VILLE' => [$this->getCampus()],
            'ETAGE' => [$this->getHpSite() . ' (' . $this->getLevel() . ')'],
            'ECOLE' => $this->inIgor ? $schoolLabels : [],
            'STATUT BD IGOR' => $this->inIgor ? ['Actif'] : ['Inactif'],
        ];
    }

    public function __toString()
    {
        return $this->getHpRewriteName();
    }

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

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
    }

    public function getIgorName(): ?string
    {
        return $this->igorName;
    }

    public function setIgorName(?string $igorName): static
    {
        $this->igorName = $igorName;
        return $this;
    }

    public function getHpRewriteName(): ?string
    {
        return $this->hpRewriteName ?: $this->igorName;
    }

    public function setHpRewriteName(?string $hpRewriteName): static
    {
        $this->hpRewriteName = $hpRewriteName;
        return $this;
    }

    public function getCapacity(): ?int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): static
    {
        $this->capacity = $capacity;
        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;
        return $this;
    }

    public function getClassroomCategory(): ?ClassroomCategory
    {
        return $this->classroomCategory;
    }

    public function setClassroomCategory(ClassroomCategory $classroomCategory): static
    {
        $this->classroomCategory = $classroomCategory;
        return $this;
    }

    public function getCampus(): ?string
    {
        return $this->campus;
    }

    public function setCampus(string $campus): static
    {
        $this->campus = $campus;
        return $this;
    }

    public function isInIgor(): bool
    {
        return $this->inIgor;
    }

    public function setInIgor(bool $inIgor): static
    {
        $this->inIgor = $inIgor;
        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpClassroom $hpClassroom) => $hpClassroom->getYear() === $year && $hpClassroom->getHpUid()
        );
    }

    public function isError(): bool
    {
        return $this->error;
    }

    public function setError(bool $error): static
    {
        $this->error = $error;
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
            $logHpSoap->setClassroom($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getClassroom() === $this) {
                $logHpSoap->setClassroom(null);
            }
        }

        return $this;
    }

    public function getHpObject(Year $year): ?HpClassroom
    {
        return $this->hpObjects->filter(
            fn(HpClassroom $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpClassroom $hpClassroom): static
    {
        if (!$this->hpObjects->contains($hpClassroom)) {
            $this->hpObjects->add($hpClassroom);
            $hpClassroom->setClassroom($this);
        }

        return $this;
    }

    public function isToSync(): ?bool
    {
        return $this->toSync;
    }

    public function setToSync(bool $toSync): static
    {
        $this->toSync = $toSync;
        return $this;
    }
}

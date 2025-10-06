<?php

namespace App\Entity\Igor;

use App\Entity\Hp\HpClassroomCategory;
use App\Entity\Hp\LogHpSoap;
use App\Entity\School;
use App\Entity\Year;
use App\Interface\InterfaceHpClassroomCategory;
use App\Repository\Igor\ClassroomCategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ClassroomCategoryRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class ClassroomCategory implements InterfaceHpClassroomCategory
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

    #[ORM\OneToMany(mappedBy: "classroomCategory", targetEntity: Classroom::class)]
    private Collection $classrooms;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Building $building = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $error = false;

    #[ORM\OneToMany(mappedBy: 'classroomCategory', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\OneToMany(
        mappedBy: 'classroomCategory',
        targetEntity: HpClassroomCategory::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    public function getHpName(): string
    {
        return trim($this->getHpRewriteName());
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
        return 'CAT' . $this->getIgorUid();
    }

    public function getHpSite(): ?string
    {
        return trim($this->getBuilding()?->getIgorName());
    }

    public function getHpOptions(): array
    {
        $schools = $this->getBuilding()?->getCampus()?->getRegion()?->getSchools() ?: [];

        $schoolLabels = [];
        /** @var School $school */
        foreach ($schools as $school) {
            $schoolLabels[] = vsprintf('%s %s', [
                $school->getBrand()->getIgorLongName(),
                $school->getRegion()->getCampus()?->getHpName(),
            ]);
        }

        $schoolLabels = array_unique($schoolLabels);

        return [
            'VILLE' => [$this->getCampus()],
            'ECOLE' => $schoolLabels,
        ];
    }

    public function __toString()
    {
        return $this->getHpRewriteName() ?: 'empty ClassroomCategory';
    }

    public function getCampus(): ?string
    {
        return $this->getActiveClassrooms()->count() > 0 ? $this->getActiveClassrooms()->first()->getCampus() : '';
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

    public function setIgorName(string $igorName): static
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

    public function __construct()
    {
        $this->classrooms = new ArrayCollection();
        $this->logsHpSoap = new ArrayCollection();
    }

    public function getActiveClassrooms(): Collection
    {
        return $this->classrooms->filter(
            function (Classroom $classroom) {
                return $classroom->isInIgor();
            }
        );
    }

    public function getClassrooms(): Collection
    {
        return $this->classrooms;
    }

    public function getBuilding(): ?Building
    {
        return $this->building;
    }

    public function setBuilding(?Building $building): static
    {
        $this->building = $building;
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
            fn(
                $key,
                HpClassroomCategory $hpClassroomCategory
            ) => $hpClassroomCategory->getYear() === $year && $hpClassroomCategory->getHpUid()
        );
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
            $logHpSoap->setClassroomCategory($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getClassroomCategory() === $this) {
                $logHpSoap->setClassroomCategory(null);
            }
        }

        return $this;
    }

    public function getHpObject(Year $year): ?HpClassroomCategory
    {
        return $this->hpObjects->filter(
            fn(HpClassroomCategory $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpClassroomCategory $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setClassroomCategory($this);
        }

        return $this;
    }
}

<?php

namespace App\Entity\Igor;

use App\Entity\ActionProduction;
use App\Entity\GeneratedWeek;
use App\Entity\Hp\HpPromotion;
use App\Entity\Hp\HpTd;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Student;
use App\Entity\Week;
use App\Entity\Year;
use App\Repository\Igor\ClassGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ClassGroupRepository::class)]
#[ORM\MappedSuperclass]
#[ORM\InheritanceType("SINGLE_TABLE")]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap(['Promotion' => Promotion::class, 'Td' => Td::class])]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
abstract class ClassGroup
{
    use TimestampableEntity;

    #[ORM\Column] #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true, nullable: false)]
    private ?string $igorUid = '';

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $groupNumber = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorName = null;

    #[ORM\ManyToOne(targetEntity: ActionProduction::class)]
    #[ORM\JoinColumn(name: "actionProduction_id", referencedColumnName: "id", nullable: true)]
    private ?ActionProduction $actionProduction = null;

    #[ORM\ManyToMany(targetEntity: Student::class, mappedBy: "classGroups")]
    private Collection $students;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $codeModule = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $programme = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $error = false;

    #[ORM\OneToMany(mappedBy: 'classGroup', targetEntity: GeneratedWeek::class)]
    private Collection $generatedWeeks;

    #[ORM\ManyToMany(targetEntity: Year::class)]
    private Collection $years;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\OneToMany(mappedBy: 'classGroup', targetEntity: ClassGroupYear::class, cascade: ['persist', 'remove'])]
    private Collection $classGroupYears;

    public function __construct()
    {
        $this->students = new ArrayCollection();
        $this->generatedWeeks = new ArrayCollection();
        $this->years = new ArrayCollection();
        $this->classGroupYears = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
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

    public function getGroupNumber(): ?string
    {
        return $this->groupNumber;
    }

    public function setGroupNumber(?string $groupNumber): static
    {
        $this->groupNumber = $groupNumber;
        return $this;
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

    public function getActionProduction(): ?ActionProduction
    {
        return $this->actionProduction;
    }

    public function setActionProduction(?ActionProduction $actionProduction): static
    {
        $this->actionProduction = $actionProduction;
        return $this;
    }

    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function setStudents(Collection $students): static
    {
        $this->students = $students;
        return $this;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students[] = $student;
        }

        return $this;
    }

    public function getCodeModule(): ?string
    {
        return $this->codeModule;
    }

    public function setCodeModule(?string $codeModule): static
    {
        $this->codeModule = $codeModule;
        return $this;
    }

    public function getProgramme(): ?string
    {
        return $this->programme;
    }

    public function setProgramme(?string $programme): static
    {
        $this->programme = $programme;
        return $this;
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

    public function getError(): ?bool
    {
        return $this->error;
    }

    public function setError(?bool $error): static
    {
        $this->error = $error;
        return $this;
    }

    public function getCodeIdHp()
    {
        if ($this->getActionProduction()) {
            return $this->getActionProduction()->getActionProductionCode() . '/' . $this->getGroupNumber();
        } else {
            return $this->getIgorUid() . '/' . $this->getGroupNumber();
        }
    }

    /** @return Collection<int, GeneratedWeek> */
    public function getGeneratedWeeks(): Collection
    {
        return $this->generatedWeeks;
    }

    public function isGeneratedWeek(Week $week)
    {
        return !empty(
            array_filter($this->getGeneratedWeeks()->toArray(), function (GeneratedWeek $generatedWeek) use ($week) {
                return $generatedWeek->getWeek()->getId() === $week->getId();
            })
        );
    }

    public function __toString(): string
    {
        return (string) $this->getId();
    }

    /**
     * @return Collection<int, Year>
     */
    public function getYears(): Collection
    {
        return $this->years;
    }

    public function setYears(array $years): static
    {
        $this->years = new ArrayCollection($years);
        return $this;
    }

    public function addYear(Year $year): static
    {
        if (!$this->years->contains($year)) {
            $this->years->add($year);
        }

        return $this;
    }

    public function removeYear(Year $year): static
    {
        $this->years->removeElement($year);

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

    public function getClassGroupYears(): Collection
    {
        return $this->classGroupYears;
    }

    public function setClassGroupYears(array $classGroupYears): static
    {
        $this->classGroupYears = new ArrayCollection($classGroupYears);
        return $this;
    }

    public function addClassGroupYears(ClassGroupYear $classGroupYear): static
    {
        if (!$this->classGroupYears->contains($classGroupYear)) {
            $this->classGroupYears->add($classGroupYear);
        }

        return $this;
    }

    abstract public function getHpObject(Year $year): null|HpPromotion|HpTd;
}

<?php

namespace App\Entity;

use App\Entity\Apprenticeship;
use App\Entity\Hp\HpStudent;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Registration;
use App\Entity\Learning360Student;
use App\Entity\Year;
use App\Interface\InterfaceHpStudent;
use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Student implements InterfaceHpStudent
{
    use TimestampableEntity;

    #[Groups(['courses:errors:read', 'log:create'])]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "IDENTITY")]
    #[ORM\Column(name: "id", type: Types::INTEGER)]
    private ?int $id = null;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $igorUid = null;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $igorPersonUid = null;

    #[Groups(['courses:errors:read', 'log:create'])]
    #[ORM\Column(length: 255, nullable: false)]
    private string $name;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $birthName = null;

    #[Groups(['courses:errors:read', 'log:create'])]
    #[ORM\Column(length: 255, nullable: false)]
    private string $firstName;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 5, nullable: true)]
    private ?string $civility = null;

    #[Groups(['log:create'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $birthDate = null;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $personalEmail = null;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $professionalEmail = null;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mobilePhone = null;

    #[Groups(['log:create'])]
    #[ORM\Column(options: ["default" => false])]
    private ?bool $inIgor = false;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $error = false;

    #[Groups(['log:create'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $INECode = null;

    #[ORM\OneToMany(mappedBy: "student", targetEntity: Registration::class)]
    private Collection $registrations;

    #[ORM\OneToOne(mappedBy: 'student', cascade: ['persist', 'remove'])]
    private ?Learning360Student $learning360Object = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toGroupsSync = false;

    #[ORM\OneToMany(mappedBy: 'student', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\Column(length: 255)]
    private ?string $igor360Uid = null;

    #[ORM\OneToMany(
        mappedBy: 'student',
        targetEntity: HpStudent::class,
        cascade: ['persist'],
        fetch: 'EAGER',
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\OneToMany(mappedBy: 'student', targetEntity: Apprenticeship::class)]
    private Collection $apprenticeships;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $planningUrl = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $surveyUrl = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $agreementUrl = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $certificateUrl = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $absenceUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $studyMode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $track = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cycle = null;

    #[ORM\Column(nullable: true)]
    private ?bool $disability = null;

    public function __construct()
    {
        $this->logsHpSoap = new ArrayCollection();
        $this->registrations = new ArrayCollection();
        $this->hpObjects = new ArrayCollection();
        $this->apprenticeships = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getName() . ' ' . $this->getFirstName();
    }

    public function getId(): int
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

    public function getIgorPersonUid(): ?string
    {
        return $this->igorPersonUid;
    }

    public function setIgorPersonUid(?string $igorPersonUid): static
    {
        $this->igorPersonUid = $igorPersonUid;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        $this->setToSync(true);

        return $this;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        $this->setToSync(true);

        return $this;
    }

    public function getCivility(): ?string
    {
        return $this->civility;
    }

    public function setCivility(?string $civility): static
    {
        $this->civility = $civility;
        $this->setToSync(true);

        return $this;
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;
        $this->setToSync(true);

        return $this;
    }

    public function getPersonalEmail(): ?string
    {
        return $this->personalEmail;
    }

    public function setPersonalEmail(?string $personalEmail): static
    {
        $this->personalEmail = $personalEmail;
        $this->setToSync(true);

        return $this;
    }

    public function getProfessionalEmail(): ?string
    {
        return $this->professionalEmail;
    }

    public function setProfessionalEmail(?string $professionalEmail): static
    {
        $this->professionalEmail = $professionalEmail;
        $this->setToSync(true);

        return $this;
    }

    public function getMobilePhone(): ?string
    {
        return $this->mobilePhone;
    }

    public function setMobilePhone(?string $mobilePhone): static
    {
        $this->mobilePhone = $mobilePhone;
        $this->setToSync(true);

        return $this;
    }

    public function getBirthName(): ?string
    {
        return $this->birthName;
    }

    public function setBirthName(?string $birthName): static
    {
        $this->birthName = $birthName;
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

    public function isError(): bool
    {
        return $this->error;
    }

    public function setError(bool $error): static
    {
        $this->error = $error;

        return $this;
    }

    public function getHpIdentifier(): ?string
    {
        return $this->getIgorUid();
    }

    public function getHpLastName(): ?string
    {
        return trim($this->getName());
    }

    public function getHpFirstName(): ?string
    {
        return trim($this->getFirstName());
    }

    public function getHpBirthDate(): ?string
    {
        return $this->getBirthDate() ? $this->getBirthDate()->format('Y-m-d') : '1899-12-30';
    }

    public function getHpCivility(): ?string
    {
        return match ($this->getCivility()) {
            'F' => 'Mme',
            'M' => 'M.',
            default => ''
        };
    }

    public function getHpINECode(): ?string
    {
        return $this->getINECode() !== 'NULL' ? $this->getINECode() : null;
    }

    public function getHpSex(): ?string
    {
        return match ($this->getCivility()) {
            'F' => 'F',
            'M' => 'M',
            default => 'n'
        };
    }

    public function getHpCellNumber(): ?string
    {
        return $this->getMobilePhone();
    }

    public function getHpEmailAddress(): ?string
    {
        return trim($this->getProfessionalEmail());
    }

    public function getHpLogin(): ?string
    {
        return trim($this->getProfessionalEmail());
    }

    public function getHpOptions(): ?array
    {
        $schoolYear = [];

        /** @var Promotion $promotion */
        foreach ($this->getPromotions() as $promotion) {
            $schoolYear[] = $promotion->getSchoolYear();
        }

        return [
            'ECOLE' => $this->getSchools(),
            'MARQUE' => $this->getBrands(),
            'ANNEE SCOLAIRE' => array_unique($schoolYear),
        ];
    }

    public function getINECode(): ?string
    {
        return $this->INECode;
    }

    public function setINECode(?string $INECode): static
    {
        $this->INECode = $INECode;

        return $this;
    }

    /** @return Collection|Td[] */
    public function getTds($date = null): Collection
    {
        return $this->registrations->filter(function (Registration $registration) use ($date) {
            return (
                $registration->getClassGroup() instanceof Td
                && (!$date || ($registration->getStartAt() <= $date && $registration->getStopAt() > $date)));
        })->map(function (Registration $registration) {
            return $registration->getClassGroup();
        });
    }

    /** @return Collection|Promotion[] */
    public function getPromotions($date = null): Collection
    {
        return $this->registrations->filter(function (Registration $registration) use ($date) {
            return (
                $registration->getClassGroup() instanceof Promotion
                && (!$date || ($registration->getStartAt() <= $date && $registration->getStopAt() > $date)));
        })->map(function (Registration $registration) {
            return $registration->getClassGroup();
        });
    }

    public function getRegistrations($merge = null, $filterOnToSync = false): Collection
    {
        $registrations = $this->registrations->matching(
            Criteria::create()->orderBy(['classgroup' => Criteria::ASC, 'startAt' => Criteria::ASC])
        );

        // if $merge=true
        //   merge successive periods
        if ($merge) {
            $merged = new ArrayCollection();
            /** @var Registration $registration */
            foreach ($registrations as $registration) {
                /** @var Registration $last */
                $last = $merged->last();
                if (
                    $last && $last->getClassgroup()->getId() === $registration->getClassgroup()->getId()
                    && $last->getStopAt() >= $registration->getStartAt()
                ) {
                    // Merge period
                    $last->setStopAt($registration->getStopAt());

                    // Store linked registrations
                    $last->addLinkedRegistration($registration->getId());

                    $registration->isToSync() && $last->setToSync(true);
                } else {
                    $registration->addLinkedRegistration($registration->getId());
                    $merged->add($registration);
                }
            }
            $registrations = $merged;
        }

        if ($filterOnToSync) {
            //detect witch classgroup is to sync
            $classGroupToSync = array_unique(
                $registrations
                    ->filter(fn(Registration $registration) => $registration->isToSync())
                    ->map(fn(Registration $registration) => $registration->getClassgroup()->getId())
                    ->toArray()
            );

            //filter if classgroup is to sync
            $filteredCollection = $registrations->filter(
                fn($registration) => in_array(
                    $registration->getClassgroup()->getId(),
                    $classGroupToSync
                )
            );

            $registrations = $filteredCollection;
        }

        return $registrations;
    }

    public function getStudentPromotions($merge = null, $filterOnToSync = false): Collection
    {
        return $this->getRegistrations($merge, $filterOnToSync)->filter(function (Registration $studentClassGroup) {
            return get_class($studentClassGroup->getClassgroup()) === Promotion::class;
        });
    }

    public function getStudentTds($merge = null, $filterOnToSync = false): Collection
    {
        return $this->getRegistrations($merge, $filterOnToSync)->filter(function (Registration $studentClassGroup) {
            return get_class($studentClassGroup->getClassgroup()) === Td::class;
        });
    }

    public function isToGroupsSync(): ?bool
    {
        return $this->toGroupsSync;
    }

    public function setToGroupsSync(?bool $toGroupsSync): void
    {
        $this->toGroupsSync = $toGroupsSync;
    }

    public function getBrands(): ?array
    {
        $brands = [];
        /** @var Td $group */
        foreach ($this->getTds() as $group) {
            if ($group->getActionProduction()->getTrainingPeriod()->getBrand()) {
                $brands[] = $group->getActionProduction()->getTrainingPeriod()->getBrand()->getIgorShortName();
            }
        }
        /** @var promotion $group */
        foreach ($this->getPromotions() as $group) {
            if ($group->getActionProduction()->getTrainingPeriod()->getBrand()) {
                $brands[] = $group->getActionProduction()->getTrainingPeriod()->getBrand()->getIgorShortName();
            }
        }

        return array_unique($brands);
    }

    public function getSchools(): ?array
    {
        $schools = [];
        /** @var Td $group */
        foreach ($this->getTds() as $group) {
            if (
                $group->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()
                && $group->getActionProduction()->getTrainingPeriod()->getBrand()
            ) {
                $schools[] = $group->getActionProduction()->getTrainingPeriod()->getBrand() . ' '
                    . $group->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus();
            }
        }
        /** @var promotion $group */
        foreach ($this->getPromotions() as $group) {
            if (
                $group->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()
                && $group->getActionProduction()->getTrainingPeriod()->getBrand()
            ) {
                $schools[] = $group->getActionProduction()->getTrainingPeriod()->getBrand() . ' '
                    . $group->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus();
            }
        }

        return array_unique($schools);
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
            $logHpSoap->setStudent($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getStudent() === $this) {
                $logHpSoap->setStudent(null);
            }
        }

        return $this;
    }

    public function getHpObject(Year $year): ?HpStudent
    {
        return $this->hpObjects->filter(
            fn(HpStudent $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpStudent $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setStudent($this);
        }

        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpStudent $hpObject) => $hpObject->getYear() === $year && $hpObject->getHpUid()
        );
    }

    public function getHpUid(Year $year): ?string
    {
        return $this->getHpObject($year)?->getHpUid();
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

    public function getLearning360Object(): ?Learning360Student
    {
        return $this->learning360Object;
    }

    public function setLearning360Object(?Learning360Student $Learning360Student): self
    {
        // set the owning side of the relation if necessary
        if ($Learning360Student->getStudent() !== $this) {
            $Learning360Student->setStudent($this);
        }

        $this->learning360Object = $Learning360Student;

        return $this;
    }

    public function getIgor360Uid(): ?string
    {
        return $this->igor360Uid;
    }

    public function setIgor360Uid(string $igor360Uid): static
    {
        $this->igor360Uid = $igor360Uid;

        return $this;
    }

    public function getPlanningUrl(): ?string
    {
        return $this->planningUrl;
    }

    public function setPlanningUrl(?string $planningUrl): static
    {
        $this->planningUrl = $planningUrl;

        return $this;
    }

    public function getSurveyUrl(): ?string
    {
        return $this->surveyUrl;
    }

    public function setSurveyUrl(?string $surveyUrl): static
    {
        $this->surveyUrl = $surveyUrl;

        return $this;
    }

    public function getAgreementUrl(): ?string
    {
        return $this->agreementUrl;
    }

    public function setAgreementUrl(?string $agreementUrl): static
    {
        $this->agreementUrl = $agreementUrl;

        return $this;
    }

    public function getCertificateUrl(): ?string
    {
        return $this->certificateUrl;
    }

    public function setCertificateUrl(?string $certificateUrl): static
    {
        $this->certificateUrl = $certificateUrl;

        return $this;
    }

    public function getAbsenceUrl(): ?string
    {
        return $this->absenceUrl;
    }

    public function setAbsenceUrl(?string $absenceUrl): static
    {
        $this->absenceUrl = $absenceUrl;

        return $this;
    }

    /**
     * @return Collection<int, Apprenticeship>
     */
    public function getApprenticeships(): Collection
    {
        return $this->apprenticeships;
    }

    public function addApprenticeship(Apprenticeship $apprenticeship): static
    {
        if (!$this->apprenticeships->contains($apprenticeship)) {
            $this->apprenticeships->add($apprenticeship);
            $apprenticeship->setStudent($this);
        }

        return $this;
    }

    public function removeApprenticeship(Apprenticeship $apprenticeship): static
    {
        if ($this->apprenticeships->removeElement($apprenticeship)) {
            // set the owning side to null (unless already changed)
            if ($apprenticeship->getStudent() === $this) {
                $apprenticeship->setStudent(null);
            }
        }

        return $this;
    }

    public function getStudyMode(): ?string
    {
        return $this->studyMode;
    }

    public function setStudyMode(string $studyMode): static
    {
        $this->studyMode = $studyMode;

        return $this;
    }

    public function getTrack(): ?string
    {
        return $this->track;
    }

    public function setTrack(?string $track): static
    {
        $this->track = $track;

        return $this;
    }

    public function getCycle(): ?string
    {
        return $this->cycle;
    }

    public function setCycle(string $cycle): static
    {
        $this->cycle = $cycle;

        return $this;
    }

    public function isDisability(): ?bool
    {
        return $this->disability;
    }

    public function setDisability(bool $disability): static
    {
        $this->disability = $disability;

        return $this;
    }
}

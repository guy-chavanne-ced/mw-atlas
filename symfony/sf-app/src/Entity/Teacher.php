<?php

namespace App\Entity;

use App\Entity\Hp\HpTeacher;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Igor\Course;
use App\Entity\Year;
use App\Interface\InterfaceHpTeacher;
use App\Repository\TeacherRepository;
use App\Entity\Learning360GroupTeacher;
use App\Entity\Learning360Teacher;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TeacherRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Teacher implements InterfaceHpTeacher
{
    use TimestampableEntity;

    #[Groups(['courses:errors:read', 'log:create'])]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "IDENTITY")]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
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

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $brand = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $campus = null;

    #[ORM\OneToMany(mappedBy: "teacher", targetEntity: Contract::class)]
    private Collection $contracts;

    #[ORM\OneToMany(mappedBy: "teacher", targetEntity: Course::class)]
    private Collection $courses;

    #[ORM\OneToMany(mappedBy: 'teacher', targetEntity: LogHpSoap::class)]
    private Collection $logsHpSoap;

    #[ORM\OneToMany(
        mappedBy: 'teacher',
        targetEntity: HpTeacher::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $hpObjects;

    #[ORM\Column]
    private ?bool $toSync = null;

    #[ORM\OneToOne(mappedBy: 'teacher', cascade: ['persist', 'remove'])]
    private ?Learning360GroupTeacher $learning360GroupTeacher = null;

    #[ORM\OneToOne(mappedBy: 'teacher', cascade: ['persist', 'remove'])]
    private ?Learning360Teacher $learning360Object = null;

    #[ORM\Column(length: 255)]
    private ?string $igor360Uid = null;

    #[Groups(['log:create'])]
    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER, nullable: true)]
    private ?int $ypareoUid = null;

    #[Groups(['log:create'])]
    #[ORM\Column(name: 'in_ypareo', type: Types::BOOLEAN, options: ["default" => false])]
    private ?bool $inYpareo = false;

    #[ORM\Column(name: 'social_security_number', type: Types::STRING, nullable: true)]
    private ?string $socialSecurityNumber = null;

    public function __construct()
    {
        $this->contracts = new ArrayCollection();
        $this->courses = new ArrayCollection();
        $this->logsHpSoap = new ArrayCollection();
        $this->hpObjects = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getName() . ' ' . $this->getFirstName();
    }

    public function getId(): int
    {
        return $this->id;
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

    public function getHpLastName()
    {
        return trim(substr($this->getName(), 0, 65));
    }

    public function getHpFirstName()
    {
        return trim(substr($this->getFirstName(), 0, 40));
    }

    public function getHpCode()
    {
        return $this->getIgorUid();
    }

    public function getHpIdentifier()
    {
        return $this->getIgorUid();
    }

    public function getHpCivility()
    {
        return $this->getCivility();
    }

    public function getHpEmailAddress()
    {
        return trim($this->getProfessionalEmail());
    }

    public function getHpEmailAddress2()
    {
        return trim($this->getPersonalEmail());
    }

    public function getHpCellNumber()
    {
        return $this->getMobilePhone();
    }

    public function getHpLogin()
    {
        return trim($this->getProfessionalEmail());
    }

    public function getHpBirthDate(): string
    {
        return $this->getBirthDate() ? $this->getBirthDate()->format('Y-m-d') : '1899-12-30';
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(?string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getCampus(): ?string
    {
        return $this->campus;
    }

    public function setCampus(?string $campus): static
    {
        $this->campus = $campus;

        return $this;
    }

    public function getContracts($year = null): Collection
    {
        $contracts = $this->contracts;

        if ($year) {
            $contracts = $contracts->filter(
                function (Contract $contract) use ($year) {
                    return $contract->isOnYear($year);
                }
            );
        }

        return $contracts;
    }

    public function getCourses(): Collection
    {
        return $this->courses;
    }

    public function getBrands(): ?array
    {
        $brands = [];

        foreach ($this->getContracts() as $contract) {
            $lines = $contract->getContractLines();

            /** @var ContractLine $line */
            foreach ($lines as $line) {
                if ($line->getActionProduction()->getTrainingPeriod()->getBrand()) {
                    $brands[] = $line->getActionProduction()->getTrainingPeriod()->getBrand()?->getIgorShortName();
                }
            }
        }

        return array_unique($brands);
    }

    public function getCities(): ?array
    {
        $cities = array();

        foreach ($this->getContracts() as $contract) {
            $lines = $contract->getContractLines();

            /** @var ContractLine $line */
            foreach ($lines as $line) {
                if ($line->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()) {
                    $cities[] =
                        $line->getActionProduction()->getTrainingPeriod()->getRegion()->getCampus()->getHpName();
                }
            }
        }

        return array_unique($cities);
    }

    public function getAccountingEstablishments(): ?array
    {
        $establishments = array();

        /** @var Contract $contract */
        foreach ($this->getContracts() as $contract) {
            $contract->getAccountingEstablishment()
            && $establishments[] = $contract->getAccountingEstablishment()->getName();
        }

        return array_unique($establishments);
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
            $logHpSoap->setTeacher($this);
        }

        return $this;
    }

    public function removeLogHpSoap(LogHpSoap $logHpSoap): static
    {
        if ($this->logsHpSoap->removeElement($logHpSoap)) {
            // set the owning side to null (unless already changed)
            if ($logHpSoap->getTeacher() === $this) {
                $logHpSoap->setTeacher(null);
            }
        }

        return $this;
    }

    public function getHpObjects(): Collection
    {
        return $this->hpObjects;
    }

    public function getHpObject(Year $year): ?HpTeacher
    {
        return $this->hpObjects->filter(
            fn(HpTeacher $hpObject) => $hpObject->getYear() === $year
        )->first() ?: null;
    }

    public function addHpObject(HpTeacher $hpObject): static
    {
        if (!$this->hpObjects->contains($hpObject)) {
            $this->hpObjects->add($hpObject);
            $hpObject->setTeacher($this);
        }

        return $this;
    }

    public function isInHp(Year $year): bool
    {
        return $this->hpObjects->exists(
            fn($key, HpTeacher $hpTeacher) => $hpTeacher->getYear() === $year && $hpTeacher->getHpUid()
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

    public function getLearning360GroupTeacher(): ?Learning360GroupTeacher
    {
        return $this->learning360GroupTeacher;
    }

    public function setLearning360GroupTeacher(?Learning360GroupTeacher $learning360GroupTeacher): self
    {
        $this->learning360GroupTeacher = $learning360GroupTeacher;
        return $this;
    }

    public function getLearning360Object(): ?Learning360Teacher
    {
        return $this->learning360Object;
    }

    public function setLearning360Object(?Learning360Teacher $learning360Teacher): self
    {
        $this->learning360Object = $learning360Teacher;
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

    public function getYpareoUid(): ?int
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(?int $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }

    public function getInYpareo(): ?bool
    {
        return $this->inYpareo;
    }

    public function setInYpareo(?bool $inYpareo): static
    {
        $this->inYpareo = $inYpareo;

        return $this;
    }

    public function getSocialSecurityNumber(): ?string
    {
        return $this->socialSecurityNumber;
    }

    public function setSocialSecurityNumber(?string $socialSecurityNumber): static
    {
        $this->socialSecurityNumber = $socialSecurityNumber;

        return $this;
    }
}

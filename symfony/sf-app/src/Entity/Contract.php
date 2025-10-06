<?php

namespace App\Entity;

use App\Repository\ContractRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ContractRepository::class)]
class Contract
{
    use TimestampableEntity;

    public function __construct()
    {
        $this->contractLines = new ArrayCollection();
        $this->years = new ArrayCollection();
    }

    private string $modelTeacherId = '';

    #[Groups(['courses:errors:read'])]
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\OneToMany(mappedBy: "contract", targetEntity: ContractLine::class)]
    private Collection $contractLines;

    #[ORM\ManyToOne(inversedBy: "contracts", targetEntity: Teacher::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Teacher $teacher = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startAt = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $stopAt = null;

    #[ORM\ManyToOne(targetEntity: ContractStatus::class)]
    private ?ContractStatus $contractStatus = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $amendmentContractNumber = null;

    #[ORM\ManyToOne(targetEntity: StandardContract::class)]
    private ?StandardContract $standardContract = null;

    #[ORM\ManyToOne]
    private ?AccountingEstablishment $accountingEstablishment = null;

    #[ORM\ManyToMany(targetEntity: Year::class)]
    private Collection $years;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER, nullable: true)]
    private ?string $ypareoUid = null;

    public function getModelTeacherId(): string
    {
        return $this->modelTeacherId;
    }

    public function setModelTeacherId($modelTeacherId): static
    {
        $this->modelTeacherId = $modelTeacherId;

        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContractLines()
    {
        return $this->contractLines;
    }

    public function setContractLines($contractLines): static
    {
        $this->contractLines = $contractLines;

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

    public function getStartAt(): ?\DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(?\DateTimeImmutable $startAt): static
    {
        $this->startAt = $startAt;

        return $this;
    }

    public function getStopAt(): ?\DateTimeImmutable
    {
        return $this->stopAt;
    }

    public function setStopAt(?\DateTimeImmutable $stopAt): static
    {
        $this->stopAt = $stopAt;

        return $this;
    }

    public function getContractStatus(): ?ContractStatus
    {
        return $this->contractStatus;
    }

    public function setContractStatus(?ContractStatus $contractStatus): static
    {
        $this->contractStatus = $contractStatus;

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

    public function getStandardContract(): ?StandardContract
    {
        return $this->standardContract;
    }

    public function setStandardContract(?StandardContract $standardContract): static
    {
        $this->standardContract = $standardContract;

        return $this;
    }

    public function getAccountingEstablishment(): ?AccountingEstablishment
    {
        return $this->accountingEstablishment;
    }

    public function setAccountingEstablishment(?AccountingEstablishment $accountingEstablishment): static
    {
        $this->accountingEstablishment = $accountingEstablishment;

        return $this;
    }

    public function isActiveBetween($start, $stop): bool
    {
        if ($this->startAt > $stop) {
            return false;
        }

        if ($this->stopAt && $this->stopAt < $start) {
            return false;
        }

        return true;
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

    public function isOnYear(Year $year): bool
    {
        return $this->years->contains($year);
    }

    public function getYpareoUid(): ?string
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(?string $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }
}

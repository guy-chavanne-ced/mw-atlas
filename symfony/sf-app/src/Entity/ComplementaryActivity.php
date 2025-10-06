<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\ComplementaryActivityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ApiResource]
#[ORM\Entity(repositoryClass: ComplementaryActivityRepository::class)]
#[UniqueEntity(['contract', 'type', 'dateApplication'])]
class ComplementaryActivity
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'type', type: Types::STRING, length: 255)]
    private ?string $type = null;

    #[ORM\Column(name: 'cost', type: Types::FLOAT)]
    private ?float $cost = null;

    #[ORM\Column(name: 'quantity', type: Types::FLOAT)]
    private ?float $quantity = null;

    #[ORM\Column(name: 'application_date', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $applicationDate = null;

    #[ORM\ManyToOne(targetEntity: Contract::class)]
    private ?Contract $contract = null;

    #[ORM\ManyToOne(targetEntity: ContractLine::class)]
    private ?ContractLine $contractLine = null;

    #[ORM\ManyToOne(targetEntity: ActionProduction::class)]
    private ?ActionProduction $actionProduction = null;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER)]
    private ?int $ypareoUid = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCost(): ?float
    {
        return $this->cost;
    }

    public function setCost(float $cost): static
    {
        $this->cost = $cost;

        return $this;
    }

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(float $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getApplicationDate(): ?\DateTimeInterface
    {
        return $this->applicationDate;
    }

    public function setApplicationDate(\DateTimeInterface $applicationDate): static
    {
        $this->applicationDate = $applicationDate;

        return $this;
    }

    public function getContract(): ?Contract
    {
        return $this->contract;
    }

    public function setContract(?Contract $contract): static
    {
        $this->contract = $contract;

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

    public function getActionProduction(): ?ActionProduction
    {
        return $this->actionProduction;
    }

    public function setActionProduction(?ActionProduction $actionProduction): static
    {
        $this->actionProduction = $actionProduction;

        return $this;
    }

    public function getYpareoUid(): ?int
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(int $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }
}

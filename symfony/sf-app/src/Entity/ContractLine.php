<?php

namespace App\Entity;

use App\Repository\ContractLineRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ContractLineRepository::class)]
class ContractLine
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: "contractLines", targetEntity: Contract::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Contract $contract = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ActionProduction $actionProduction = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?CourseType $courseType = null;

    #[ORM\Column(name: 'cost', type: Types::FLOAT)]
    private ?float $cost = null;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER)]
    private ?int $ypareoUid = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getActionProduction(): ?ActionProduction
    {
        return $this->actionProduction;
    }

    public function setActionProduction(?ActionProduction $actionProduction): static
    {
        $this->actionProduction = $actionProduction;

        return $this;
    }

    public function getCourseType(): ?CourseType
    {
        return $this->courseType;
    }

    public function setCourseType(?CourseType $courseType): static
    {
        $this->courseType = $courseType;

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

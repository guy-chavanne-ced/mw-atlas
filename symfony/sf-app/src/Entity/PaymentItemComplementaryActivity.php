<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Enum\RoleEnum;
use App\Repository\PaymentItemComplementaryActivityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(
            securityPostDenormalize: "is_granted('" . RoleEnum::ADMINISTRATIVE_MANAGER->value . "', object) 
                or is_granted('" . RoleEnum::PROJECT_MANAGER->value . "', object)"
        ),
        new Patch(
            security: "is_granted('" . RoleEnum::ADMINISTRATIVE_MANAGER->value . "', object) 
                or is_granted('" . RoleEnum::PROJECT_MANAGER->value . "', object)"
        ),
    ]
)]
#[ApiFilter(SearchFilter::class, properties: [
    'paymentExport' => 'exact',
    'complementaryActivity' => 'exact',
])]
#[ORM\Entity(repositoryClass: PaymentItemComplementaryActivityRepository::class)]
#[UniqueEntity(['paymentExport', 'complementaryActivity'])]
class PaymentItemComplementaryActivity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: PaymentExport::class)]
    private ?PaymentExport $paymentExport = null;

    #[ORM\ManyToOne(targetEntity: ComplementaryActivity::class)]
    private ?ComplementaryActivity $complementaryActivity = null;

    #[ORM\ManyToOne(targetEntity: PaymentItemStatus::class)]
    private ?PaymentItemStatus $paymentItemStatus = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPaymentExport(): ?PaymentExport
    {
        return $this->paymentExport;
    }

    public function setPaymentExport(?PaymentExport $paymentExport): static
    {
        $this->paymentExport = $paymentExport;

        return $this;
    }

    public function getComplementaryActivity(): ?ComplementaryActivity
    {
        return $this->complementaryActivity;
    }

    public function setComplementaryActivity(?ComplementaryActivity $complementaryActivity): static
    {
        $this->complementaryActivity = $complementaryActivity;

        return $this;
    }

    public function getPaymentItemStatus(): ?PaymentItemStatus
    {
        return $this->paymentItemStatus;
    }

    public function setPaymentItemStatus(?PaymentItemStatus $paymentItemStatus): static
    {
        $this->paymentItemStatus = $paymentItemStatus;

        return $this;
    }
}

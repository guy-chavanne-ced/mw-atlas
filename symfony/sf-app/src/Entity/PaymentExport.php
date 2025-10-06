<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\PaymentExportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;

#[ApiResource]
#[ApiFilter(SearchFilter::class, properties: [
    'accountingEstablishment' => 'exact',
    'paymentPeriod' => 'exact',
])]
#[ORM\Entity(repositoryClass: PaymentExportRepository::class)]
#[UniqueEntity(['accountingEstablishment', 'paymentPeriod'])]
class PaymentExport
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: AccountingEstablishment::class)]
    private ?AccountingEstablishment $accountingEstablishment = null;

    #[ORM\ManyToOne(targetEntity: PaymentPeriod::class)]
    private ?PaymentPeriod $paymentPeriod = null;

    #[ORM\ManyToOne(targetEntity: PaymentExportStatus::class)]
    private ?PaymentExportStatus $paymentExportStatus = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getPaymentPeriod(): ?PaymentPeriod
    {
        return $this->paymentPeriod;
    }

    public function setPaymentPeriod(?PaymentPeriod $paymentPeriod): static
    {
        $this->paymentPeriod = $paymentPeriod;

        return $this;
    }

    public function getPaymentExportStatus(): ?PaymentExportStatus
    {
        return $this->paymentExportStatus;
    }

    public function setPaymentExportStatus(?PaymentExportStatus $paymentExportStatus): static
    {
        $this->paymentExportStatus = $paymentExportStatus;

        return $this;
    }

    public function getPaymentExportStatusCode(): ?string
    {
        return $this?->paymentExportStatus->getCode();
    }
}

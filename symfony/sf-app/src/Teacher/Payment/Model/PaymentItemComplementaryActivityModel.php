<?php

namespace App\Teacher\Payment\Model;

readonly class PaymentItemComplementaryActivityModel
{
    public function __construct(
        private int $complementaryActivityId,
        private string $accountingEstablishment,
        private int $contractNumber,
        private string $standardContract,
        private \DateTimeInterface $dateTime,
        private string $paymentType,
        private float $rate,
        private int $quantity,
        private string $activityType,
        private ?int $contractLineId,
        private ?string $actionProductionCode,
        private ?string $regionName,
        private ?string $brandName,
        private ?string $promotionCode,
        private ?int $paymentItemComplementaryActivityId,
        private ?int $paymentExportId,
        private ?int $paymentItemStatusId,
    ) {
    }

    public function getComplementaryActivityId(): int
    {
        return $this->complementaryActivityId;
    }

    public function getAccountingEstablishment(): string
    {
        return $this->accountingEstablishment;
    }

    public function getContractNumber(): int
    {
        return $this->contractNumber;
    }

    public function getStandardContract(): string
    {
        return $this->standardContract;
    }

    public function getDateTime(): \DateTimeInterface
    {
        return $this->dateTime;
    }

    public function getRegionName(): string
    {
        return $this->regionName;
    }

    public function getBrandName(): string
    {
        return $this->brandName;
    }

    public function getPaymentType(): string
    {
        return $this->paymentType;
    }

    public function getPromotionCode(): string
    {
        return $this->promotionCode;
    }

    public function getActionProductionCode(): string
    {
        return $this->actionProductionCode;
    }

    public function getRate(): float
    {
        return $this->rate;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getActivityType(): ?string
    {
        return $this->activityType;
    }

    public function getContractLineId(): ?int
    {
        return $this->contractLineId;
    }

    public function getPaymentItemComplementaryActivityId(): ?int
    {
        return $this->paymentItemComplementaryActivityId;
    }

    public function getPaymentExportId(): ?int
    {
        return $this->paymentExportId;
    }

    public function getPaymentItemStatusId(): ?int
    {
        return $this->paymentItemStatusId;
    }
}

<?php

namespace App\Teacher\Payment\Model;

readonly class PaymentItemCourseModel
{
    public function __construct(
        private int $courseId,
        private string $accountingEstablishment,
        private int $contractNumber,
        private string $standardContract,
        private \DateTimeInterface $startAt,
        private \DateTimeInterface $stopAt,
        private string $regionName,
        private string $brandName,
        private string $paymentType,
        private string $promotionCode,
        private string $actionProductionCode,
        private float $rate,
        private int $quantity,
        private ?string $activityType,
        private ?int $paymentItemCourseId,
        private ?int $paymentExportId,
        private ?int $paymentItemStatusId,
    ) {
    }

    public function getCourseId(): int
    {
        return $this->courseId;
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

    public function getStartAt(): \DateTimeInterface
    {
        return $this->startAt;
    }

    public function getStopAt(): \DateTimeInterface
    {
        return $this->stopAt;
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

    public function getPaymentItemCourseId(): ?int
    {
        return $this->paymentItemCourseId;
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

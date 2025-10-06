<?php

namespace App\Teacher\Payment\Model;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Teacher\Payment\Provider\PaymentItemStatusProvider;

#[ApiResource]
#[GetCollection(
    uriTemplate: '/payment_item_statuses_translated',
    name: 'api_payment_item_statuses_translated',
    provider: PaymentItemStatusProvider::class
)]
class PaymentItemStatusModel
{
    public function __construct(
        private readonly int $id,
        private readonly string $code,
        private readonly string $label,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}

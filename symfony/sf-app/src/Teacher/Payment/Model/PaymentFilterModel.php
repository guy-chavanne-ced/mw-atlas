<?php

namespace App\Teacher\Payment\Model;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Teacher\Payment\Provider\PaymentFilterProvider;

#[ApiResource]
#[GetCollection(
    uriTemplate:
    '/teacher/payment/accounting_establishments/{accountingEstablishmentId}/filters',
    name: 'api_teacher_payment_filters_by_accounting_establishment',
    provider: PaymentFilterProvider::class
)]
class PaymentFilterModel
{
    public function __construct(
        private readonly BrandContainerModel $brandContainer
    ) {
    }

    public function getBrandContainer(): BrandContainerModel
    {
        return $this->brandContainer;
    }
}

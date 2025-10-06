<?php

namespace App\Teacher\Payment\Model;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Teacher\Payment\Provider\PaymentDataProvider;

#[ApiResource]
#[GetCollection(
    uriTemplate:
        '/payment_data/accounting_establishments/{accountingEstablishmentId}/payment_periods/{paymentPeriodId}',
    name: 'api_payment_data_by_accounting_establishment_and_payment_period',
    provider: PaymentDataProvider::class,
    extraProperties: [
        'openapi_context' => [
            'parameters' => [
                [
                    'name' => 'teacherId',
                    'in' => 'query',
                    'required' => false,
                    'schema' => ['type' => 'string'],
                    'description' => 'Filter payment data by teacher id'
                ]
            ]
        ]
    ],
)]
class PaymentDataModel
{
    public function __construct(
        private ErrorContainerModel $errorContainer,
        private ToQualifyContainerModel $toQualifyContainer,
    ) {
    }

    public function getErrorContainer(): ErrorContainerModel
    {
        return $this->errorContainer;
    }

    public function getToQualifyContainer(): ToQualifyContainerModel
    {
        return $this->toQualifyContainer;
    }
}

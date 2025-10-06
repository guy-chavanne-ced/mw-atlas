<?php

namespace App\Teacher\Payment\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\PaymentItemStatusRepository;
use App\Teacher\Payment\Model\PaymentItemStatusModel;
use Symfony\Contracts\Translation\TranslatorInterface;

class PaymentItemStatusProvider implements ProviderInterface
{
    public function __construct(
        private readonly PaymentItemStatusRepository $paymentItemStatusRepository,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * @return PaymentItemStatusModel[]
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $data = [];

        foreach ($this->paymentItemStatusRepository->findAll() as $paymentItemStatus) {
            $data[] = new PaymentItemStatusModel(
                $paymentItemStatus->getId(),
                $paymentItemStatus->getCode(),
                $this->translator->trans($paymentItemStatus->getCode())
            );
        }

        return $data;
    }
}

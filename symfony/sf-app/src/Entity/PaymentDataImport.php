<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Controller\Api\GetLastPaymentDataImportController;
use App\Repository\PaymentDataImportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            uriTemplate: '/payment_data_imports/last',
            controller: GetLastPaymentDataImportController::class,
            normalizationContext: ['groups' => ['payment:last:read']],
            name: 'get_last_payment_data_import',
        )
    ]
)]
#[ORM\Entity(repositoryClass: PaymentDataImportRepository::class)]
class PaymentDataImport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    #[Groups(['payment:last:read'])]
    private ?int $id = null;

    #[ORM\Column(name: 'synchronization_date', type: Types::DATETIME_IMMUTABLE)]
    #[Groups(['payment:last:read'])]
    private ?\DateTimeInterface $synchronizationDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSynchronizationDate(): ?\DateTimeInterface
    {
        return $this->synchronizationDate;
    }

    public function setSynchronizationDate(\DateTimeInterface $synchronizationDate): static
    {
        $this->synchronizationDate = $synchronizationDate;

        return $this;
    }
}

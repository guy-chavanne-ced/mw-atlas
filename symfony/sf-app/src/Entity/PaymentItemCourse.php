<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Entity\Igor\Course;
use App\Enum\RoleEnum;
use App\Repository\PaymentItemCourseRepository;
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
    'course' => 'exact',
])]
#[ORM\Entity(repositoryClass: PaymentItemCourseRepository::class)]
#[UniqueEntity(['paymentExport', 'course'])]
class PaymentItemCourse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: PaymentExport::class)]
    private ?PaymentExport $paymentExport = null;

    #[ORM\ManyToOne(targetEntity: Course::class)]
    private ?Course $course = null;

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

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(?Course $course): static
    {
        $this->course = $course;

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

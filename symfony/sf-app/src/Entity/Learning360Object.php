<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
#[ORM\MappedSuperclass]
#[ORM\InheritanceType("SINGLE_TABLE")]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap([
    'Student' => Learning360Student::class,
    'Teacher' => Learning360Teacher::class,
    'groupTeacher' => Learning360GroupTeacher::class,
    'Brand' => Learning360Brand::class,
    'Region' => Learning360Region::class,
    'School' => Learning360School::class,
    'TrainingPeriod' => Learning360TrainingPeriod::class,
    'Promotion' => Learning360Promotion::class,
    'SchoolTeacher' => Learning360SchoolTeacher::class,
    'Td' => Learning360Td::class,
])]
class Learning360Object
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $learning360Uid = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toSync = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toSyncRight = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLearning360Uid(): ?string
    {
        return $this->learning360Uid;
    }

    public function setLearning360Uid(?string $learning360Uid): static
    {
        $this->learning360Uid = $learning360Uid;

        return $this;
    }

    public function isToSync(): ?bool
    {
        return $this->toSync;
    }

    public function setToSync(?bool $toSync): static
    {
        $this->toSync = $toSync;
        return $this;
    }

    public function isToSyncRight(): ?bool
    {
        return $this->toSyncRight;
    }

    public function setToSyncRight(?bool $toSyncRight): static
    {
        $this->toSyncRight = $toSyncRight;
        return $this;
    }
}

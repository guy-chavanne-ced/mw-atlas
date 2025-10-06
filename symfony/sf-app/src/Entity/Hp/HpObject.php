<?php

namespace App\Entity\Hp;

use App\Entity\Year;
use App\Repository\Hp\HpObjectRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HpObjectRepository::class)]
#[ORM\MappedSuperclass]
#[ORM\InheritanceType("SINGLE_TABLE")]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap([
    'Student' => HpStudent::class,
    'Teacher' => HpTeacher::class,
    'Classroom' => HpClassroom::class,
    'ClassroomCategory' => HpClassroomCategory::class,
    'Promotion' => HpPromotion::class,
    'Td' => HpTd::class,
    'Partition' => HpPartition::class,
    'Company' => HpCompany::class,
    'Tutor' => HpTutor::class,
    'Apprenticeship' => HpApprenticeship::class,
])]
#[ORM\Table(uniqueConstraints: [
    new ORM\UniqueConstraint(name: 'uniqueTeacherYear', columns: ['teacher_id', 'year_id']),
    new ORM\UniqueConstraint(name: 'uniqueStudentYear', columns: ['student_id', 'year_id']),
    new ORM\UniqueConstraint(name: 'uniquePromotionYear', columns: ['promotion_id', 'year_id']),
    new ORM\UniqueConstraint(name: 'uniqueTdYear', columns: ['td_id', 'year_id']),
    new ORM\UniqueConstraint(name: 'uniqueClassroomYear', columns: ['classroom_id', 'year_id']),
    new ORM\UniqueConstraint(name: 'uniqueClassroomCategoryYear', columns: ['classroom_category_id', 'year_id']),
])]
class HpObject
{
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $hpUid = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Year $year = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $toSync = false;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;
        return $this;
    }

    public function getHpUid(): ?string
    {
        return $this->hpUid;
    }

    public function setHpUid(?string $hpUid): static
    {
        $this->hpUid = $hpUid;
        return $this;
    }

    public function getYear(): ?Year
    {
        return $this->year;
    }

    public function setYear(?Year $year): static
    {
        $this->year = $year;
        return $this;
    }

    public function isToSync(): bool
    {
        return $this->toSync;
    }

    public function setToSync(bool $toSync): static
    {
        $this->toSync = $toSync;
        return $this;
    }
}

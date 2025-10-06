<?php

namespace App\Entity;

use App\Repository\CourseTypeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: CourseTypeRepository::class)]
class CourseType
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue()]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER)]
    private ?string $ypareoUid = null;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 50)]
    private ?string $name = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getYpareoUid(): ?string
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(string $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }
}

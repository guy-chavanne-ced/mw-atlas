<?php

namespace App\Entity\Igor;

use App\Entity\Year;
use App\Repository\Igor\CourseModuleRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CourseModuleRepository::class)]
#[ORM\Index(columns: ['hp_uid'], name: "hpUid_idx")]
class CourseModule
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorName = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $hpUid = null;

    #[ORM\Column]
    private ?bool $isForbidden = null;

    #[ORM\ManyToOne]
    private ?Year $year = null;

    public function getHpName(): string
    {
        return trim(mb_substr($this->getIgorName(), 0, 30));
    }

    public function getHpLongName(): string
    {
        return trim($this->getIgorName());
    }

    public function __toString()
    {
        return $this->getIgorName();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getIgorName(): ?string
    {
        return $this->igorName;
    }

    public function setIgorName(string $igorName): static
    {
        $this->igorName = $igorName;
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

    public function getIsForbidden(): ?bool
    {
        return $this->isForbidden;
    }

    public function setIsForbidden(bool $isForbidden): static
    {
        $this->isForbidden = $isForbidden;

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
}

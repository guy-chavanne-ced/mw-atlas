<?php

namespace App\Entity\Igor;

use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Building
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hpRewriteName = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Campus $campus = null;

    public function __toString()
    {
        return $this->getIgorName() ?: 'empty Building';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(string $igorUid): static
    {
        $this->igorUid = $igorUid;
        return $this;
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

    public function getHpRewriteName(): ?string
    {
        return $this->hpRewriteName;
    }

    public function setHpRewriteName(?string $hpRewriteName): static
    {
        $this->hpRewriteName = $hpRewriteName;
        return $this;
    }

    public function getCampus(): ?Campus
    {
        return $this->campus;
    }

    public function setCampus(Campus $campus): static
    {
        $this->campus = $campus;
        return $this;
    }
}

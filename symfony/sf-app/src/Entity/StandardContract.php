<?php

namespace App\Entity;

use App\Repository\StandardContractRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StandardContractRepository::class)]
class StandardContract
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER)]
    private ?int $ypareoUid = null;

    #[ORM\Column(name: 'label', type: Types::STRING, length: 50)]
    private ?string $label = null;

    #[ORM\Column(name: 'is_enabled', type: Types::BOOLEAN)]
    private ?bool $isEnabled = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getYpareoUid(): ?int
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(int $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getIsEnabled(): ?bool
    {
        return $this->isEnabled;
    }

    public function setIsEnabled(bool $isEnabled): static
    {
        $this->isEnabled = $isEnabled;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\LogEntityRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LogEntityRepository::class)]
#[ORM\MappedSuperclass]
#[ORM\InheritanceType("SINGLE_TABLE")]
#[ORM\DiscriminatorColumn(name: 'class', type: 'string')]
#[ORM\DiscriminatorMap(['Student' => LogStudent::class])]
class LogEntity
{
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $objectId = null;

    #[ORM\Column(length: 255)]
    private ?string $action = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $loggedAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attribute = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $oldValue = null;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $newValue = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getObjectId(): ?int
    {
        return $this->objectId;
    }

    public function setObjectId(int $objectId): static
    {
        $this->objectId = $objectId;
        return $this;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(string $action): static
    {
        $this->action = $action;
        return $this;
    }

    public function getLoggedAt(): ?\DateTime
    {
        return $this->loggedAt;
    }

    public function setLoggedAt(?\DateTime $loggedAt): static
    {
        $this->loggedAt = $loggedAt;
        return $this;
    }

    public function getAttribute(): ?string
    {
        return $this->attribute;
    }

    public function setAttribute(?string $attribute): static
    {
        $this->attribute = $attribute;
        return $this;
    }

    public function getOldValue(): ?string
    {
        return $this->oldValue;
    }

    public function setOldValue(?string $oldValue): static
    {
        $this->oldValue = $oldValue;
        return $this;
    }

    public function getNewValue(): ?string
    {
        return $this->newValue;
    }

    public function setNewValue(?string $newValue): static
    {
        $this->newValue = $newValue;
        return $this;
    }
}

<?php

namespace App\Entity\Igor;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class LogIgorImport
{
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $classname = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 255)]
    private ?string $message = null;

    #[ORM\Column(length: 255)]
    private ?string $attribName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $value = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $firstView = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastView = null;

    #[ORM\Column]
    private ?int $countView = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClassname(): ?string
    {
        return $this->classname;
    }

    public function setClassname(string $classname): static
    {
        $this->classname = $classname;

        return $this;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(?string $igorUid): static
    {
        $this->igorUid = $igorUid;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $type): static
    {
        $this->message = $type;

        return $this;
    }

    public function getAttribName(): ?string
    {
        return $this->attribName;
    }

    public function setAttribName(string $attribName): static
    {
        $this->attribName = $attribName;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getFirstView(): ?\DateTimeImmutable
    {
        return $this->firstView;
    }

    public function setFirstView(\DateTimeImmutable $firstView): static
    {
        $this->firstView = $firstView;

        return $this;
    }

    public function getLastView(): ?\DateTimeImmutable
    {
        return $this->lastView;
    }

    public function setLastView(?\DateTimeImmutable $lastView): static
    {
        $this->lastView = $lastView;

        return $this;
    }

    public function getCountView(): ?int
    {
        return $this->countView;
    }

    public function setCountView(int $countView): static
    {
        $this->countView = $countView;

        return $this;
    }

    public function update(): static
    {
        if ($this->firstView) {
            $this->lastView = new \DateTimeImmutable("now");
            $this->countView++;
        }

        return $this;
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->firstView = new \DateTimeImmutable("now");
        $this->countView++;
    }
}

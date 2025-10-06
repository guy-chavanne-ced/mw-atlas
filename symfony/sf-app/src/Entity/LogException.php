<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class LogException
{
    use TimestampableEntity;

    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: false)]
    private ?string $message;

    #[ORM\Column(type: Types::TEXT, nullable: false)]
    private ?string $stackTrace;

    public function getId(): int
    {
        return $this->id;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;
        return $this;
    }

    public function getStackTrace(): string
    {
        return $this->stackTrace;
    }

    public function setStackTrace(string $stackTrace): static
    {
        $this->stackTrace = $stackTrace;
        return $this;
    }
}

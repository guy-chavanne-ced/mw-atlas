<?php

namespace App\Entity\Igor;

use App\Entity\ActionProduction;
use App\Repository\Igor\ApLinkRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity(repositoryClass: ApLinkRepository::class)]
class ApLink
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'apLinks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ActionProduction $sharedAp = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ActionProduction $linkedAp = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSharedAp(): ?ActionProduction
    {
        return $this->sharedAp;
    }

    public function setSharedAp(?ActionProduction $sharedAp): static
    {
        $this->sharedAp = $sharedAp;

        return $this;
    }

    public function getLinkedAp(): ?ActionProduction
    {
        return $this->linkedAp;
    }

    public function setLinkedAp(?ActionProduction $linkedAp): static
    {
        $this->linkedAp = $linkedAp;

        return $this;
    }
}

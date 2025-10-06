<?php

namespace App\Entity\Igor;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\Igor\CampusRepository;
use App\State\CampusProvider;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource]
#[GetCollection(
    uriTemplate: '/campus',
    normalizationContext: [
        'groups' => ['courses:errors:read']
    ],
    //    security: "is_granted('ROLE_FRONT_ANOMALIES')",
    provider: CampusProvider::class
)]
#[ORM\Entity(repositoryClass: Campusrepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Campus
{
    use TimestampableEntity;

    #[Groups(['courses:errors:read'])]
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hpRewriteName = null;

    #[ORM\OneToOne(mappedBy: 'campus', targetEntity: Region::class, cascade: ['persist', 'remove'])]
    private ?Region $region = null;

    public function __toString()
    {
        return $this->getHpName() ?: 'empty Campus';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getIgorUid(): ?string
    {
        return $this->igorUid;
    }

    public function setIgorUid(string $igorUid): self
    {
        $this->igorUid = $igorUid;
        return $this;
    }

    public function getIgorName(): ?string
    {
        return $this->igorName;
    }

    public function setIgorName(string $igorName): self
    {
        $this->igorName = $igorName;
        return $this;
    }

    public function getHpName(): ?string
    {
        return $this->hpRewriteName ?: $this->igorName;
    }

    public function getHpRewriteName(): ?string
    {
        return $this->hpRewriteName;
    }

    public function setHpRewriteName(?string $hpRewriteName): self
    {
        $this->hpRewriteName = $hpRewriteName;
        return $this;
    }

    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): self
    {
        $this->region = $region;
        return $this;
    }
}

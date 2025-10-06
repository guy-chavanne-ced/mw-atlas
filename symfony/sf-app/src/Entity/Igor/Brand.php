<?php

namespace App\Entity\Igor;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\Learning360Brand;
use App\Entity\School;
use App\Repository\Igor\BrandRepository;
use App\State\BrandProvider;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ApiResource]
#[GetCollection(
    uriTemplate: '/brand',
    normalizationContext: [
        'groups' => ['courses:errors:read']
    ],
    //    security: "is_granted('ROLE_FRONT_ANOMALIES')",
    provider: BrandProvider::class
)]
#[ORM\Entity(repositoryClass: BrandRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class Brand
{
    use TimestampableEntity;

    #[Groups(['courses:errors:read'])]
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorShortName = null;

    #[Groups(['courses:errors:read'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $igorLongName = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $igorCreatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $igorUpdatedAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $hpRewriteName = null;

    #[ORM\OneToOne(mappedBy: 'brand', cascade: ['persist', 'remove'])]
    private ?Learning360Brand $learning360Brand = null;

    #[ORM\OneToMany(mappedBy: 'brand', targetEntity: School::class)]
    private Collection $schools;

    public function __construct()
    {
        $this->schools = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getIgorLongName() ?: 'empty Brand';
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

    public function setIgorUid(string $igorUid): static
    {
        $this->igorUid = $igorUid;
        return $this;
    }

    public function getIgorShortName(): ?string
    {
        return $this->igorShortName;
    }

    public function setIgorShortName(string $igorShortName): static
    {
        $this->igorShortName = $igorShortName;
        return $this;
    }

    public function getIgorLongName(): ?string
    {
        return $this->igorLongName;
    }

    public function setIgorLongName(string $igorLongName): static
    {
        $this->igorLongName = $igorLongName;
        return $this;
    }

    public function getIgorCreatedAt(): ?\DateTimeImmutable
    {
        return $this->igorCreatedAt;
    }

    public function setIgorCreatedAt(\DateTimeImmutable $igorCreatedAt): static
    {
        $this->igorCreatedAt = $igorCreatedAt;
        return $this;
    }

    public function getIgorUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->igorUpdatedAt;
    }

    public function setIgorUpdatedAt(\DateTimeImmutable $igorUpdatedAt): static
    {
        $this->igorUpdatedAt = $igorUpdatedAt;
        return $this;
    }

    public function getHpName(): ?string
    {
        return $this->hpRewriteName ?: $this->igorShortName;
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

    public function getLearning360Object(): ?Learning360Brand
    {
        return $this->learning360Brand;
    }

    public function setLearning360Object(?Learning360Brand $learning360Brand): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360Brand === null && $this->learning360Brand !== null) {
            $this->learning360Brand->setBrand(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360Brand !== null && $learning360Brand->getBrand() !== $this) {
            $learning360Brand->setBrand($this);
        }

        $this->learning360Brand = $learning360Brand;

        return $this;
    }

    public function getSchools(): Collection
    {
        return $this->schools;
    }
}

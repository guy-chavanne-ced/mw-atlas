<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\AccountingEstablishmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Order;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    normalizationContext: ['groups' => ['accounting_establishment:read']],
    paginationEnabled: false,
    order: ['name' => Order::Ascending->value]
)]
#[ORM\Entity(repositoryClass: AccountingEstablishmentRepository::class)]
#[ORM\Index(columns: ['igor_uid'], name: "igorUid_idx")]
class AccountingEstablishment
{
    use TimestampableEntity;

    #[Groups(['accounting_establishment:read'])]
    #[ORM\Id] #[ORM\GeneratedValue(strategy: "IDENTITY")] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $igorUid = null;

    #[Groups(['accounting_establishment:read'])]
    #[ORM\Column(length: 50, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?bool $isAsso = null;

    #[ORM\Column(nullable: true, options: ["default" => null])]
    private ?bool $toSync = null;

    /**
     * @var Collection<int, SchoolEstablishment>
     */
    #[ORM\OneToMany(mappedBy: 'establishment', targetEntity: SchoolEstablishment::class)]
    private Collection $schoolEstablishments;

    #[ORM\Column(name: 'ypareo_uid', type: Types::INTEGER, nullable: true)]
    private ?int $ypareoUid = null;

    #[ORM\Column(name: 'in_ypareo', type: Types::BOOLEAN, options: ["default" => false])]
    private ?bool $inYpareo = false;

    public function __construct()
    {
        $this->schoolEstablishments = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getName() ?: 'empty AccountingEstablishment';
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function isIsAsso(): ?bool
    {
        return $this->isAsso;
    }

    public function setIsAsso(?bool $isAsso): static
    {
        $this->isAsso = $isAsso;

        return $this;
    }

    public function getToSync(): ?bool
    {
        return $this->toSync;
    }

    public function setToSync(?bool $toSync): static
    {
        $this->toSync = $toSync;

        return $this;
    }

    /**
     * @return Collection<int, SchoolEstablishment>
     */
    public function getSchoolEstablishments(): Collection
    {
        return $this->schoolEstablishments;
    }

    public function addSchoolEstablishment(SchoolEstablishment $schoolEstablishment): static
    {
        if (!$this->schoolEstablishments->contains($schoolEstablishment)) {
            $this->schoolEstablishments->add($schoolEstablishment);
            $schoolEstablishment->setEstablishment($this);
        }

        return $this;
    }

    public function removeSchoolEstablishment(SchoolEstablishment $schoolEstablishment): static
    {
        if ($this->schoolEstablishments->removeElement($schoolEstablishment)) {
            // set the owning side to null (unless already changed)
            if ($schoolEstablishment->getEstablishment() === $this) {
                $schoolEstablishment->setEstablishment(null);
            }
        }

        return $this;
    }

    public function getYpareoUid(): ?int
    {
        return $this->ypareoUid;
    }

    public function setYpareoUid(?int $ypareoUid): static
    {
        $this->ypareoUid = $ypareoUid;

        return $this;
    }

    public function getInYpareo(): ?bool
    {
        return $this->inYpareo;
    }

    public function setInYpareo(bool $inYpareo): static
    {
        $this->inYpareo = $inYpareo;

        return $this;
    }
}

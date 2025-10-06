<?php

namespace App\Entity;

use App\Entity\Igor\Brand;
use App\Entity\Igor\Region;
use App\Repository\SchoolRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SchoolRepository::class)]
class School
{
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $igorUid = null;

    #[ORM\ManyToOne(targetEntity: Brand::class, inversedBy: 'schools')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Brand $brand = null;

    #[ORM\ManyToOne(targetEntity: Region::class, inversedBy: 'schools')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Region $region = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toHpSync = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toLearning360Sync = null;

    #[ORM\OneToMany(mappedBy: 'school', targetEntity: RoleSchoolUser::class)]
    private Collection $roleSchoolUsers;

    /**
     * @var Collection<int, SchoolEstablishment>
     */
    #[ORM\OneToMany(mappedBy: 'school', targetEntity: SchoolEstablishment::class)]
    private Collection $schoolEstablishments;

    #[ORM\OneToOne(mappedBy: 'school', cascade: ['persist', 'remove'])]
    private ?Learning360School $learning360School = null;

    #[ORM\OneToOne(mappedBy: 'School', cascade: ['persist', 'remove'])]
    private ?Learning360SchoolTeacher $learning360SchoolTeacher = null;

    public function __construct()
    {
        $this->schoolEstablishments = new ArrayCollection();
        $this->roleSchoolUsers = new ArrayCollection();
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

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function isToHpSync(): ?bool
    {
        return $this->toHpSync;
    }

    public function setToHpSync(?bool $toHpSync): static
    {
        $this->toHpSync = $toHpSync;

        return $this;
    }

    public function isToLearning360Sync(): ?bool
    {
        return $this->toLearning360Sync;
    }

    public function setToLearning360Sync(?bool $toLearning360Sync): static
    {
        $this->toLearning360Sync = $toLearning360Sync;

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
            $schoolEstablishment->setSchool($this);
        }

        return $this;
    }

    public function removeSchoolEstablishment(SchoolEstablishment $schoolEstablishment): static
    {
        if ($this->schoolEstablishments->removeElement($schoolEstablishment)) {
            // set the owning side to null (unless already changed)
            if ($schoolEstablishment->getSchool() === $this) {
                $schoolEstablishment->setSchool(null);
            }
        }

        return $this;
    }

    public function getLearning360Object(): ?Learning360School
    {
        return $this->learning360School;
    }

    public function setLearning360School(?Learning360School $learning360School): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360School === null && $this->learning360School !== null) {
            $this->learning360School->setSchool(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360School !== null && $learning360School->getSchool() !== $this) {
            $learning360School->setSchool($this);
        }

        $this->learning360School = $learning360School;

        return $this;
    }

    public function getLearning360SchoolTeacher(): ?Learning360SchoolTeacher
    {
        return $this->learning360SchoolTeacher;
    }

    public function setLearning360SchoolTeacher(?Learning360SchoolTeacher $learning360SchoolTeacher): static
    {
        // unset the owning side of the relation if necessary
        if ($learning360SchoolTeacher === null && $this->learning360SchoolTeacher !== null) {
            $this->learning360SchoolTeacher->setSchool(null);
        }

        // set the owning side of the relation if necessary
        if ($learning360SchoolTeacher !== null && $learning360SchoolTeacher->getSchool() !== $this) {
            $learning360SchoolTeacher->setSchool($this);
        }

        $this->learning360SchoolTeacher = $learning360SchoolTeacher;

        return $this;
    }

    /**
     * @return RoleSchoolUser[]
     */
    public function getRoleSchoolUsers(): Collection
    {
        return $this->roleSchoolUsers;
    }

    public function addRoleSchoolUser(RoleSchoolUser $roleSchoolUser): static
    {
        if (!$this->roleSchoolUsers->contains($roleSchoolUser)) {
            $this->roleSchoolUsers->add($roleSchoolUser);
        }

        return $this;
    }

    public function removeRoleSchoolUser(RoleSchoolUser $roleSchoolUser): static
    {
        if ($this->roleSchoolUsers->contains($roleSchoolUser)) {
            $this->roleSchoolUsers->removeElement($roleSchoolUser);
        }

        return $this;
    }

    public function __toString(): string
    {
        return \sprintf('%s %s', $this->brand->getIgorShortName(), $this->region->getIgorName());
    }
}

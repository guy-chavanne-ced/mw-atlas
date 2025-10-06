<?php

namespace App\Entity;

use App\Entity\Igor\Brand;
use App\Repository\Learning360\Learning360BrandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Contracts\Service\Attribute\Required;

#[ORM\Entity(repositoryClass: Learning360BrandRepository::class)]
class Learning360Brand extends Learning360Object
{
    #[Required] public EntityManagerInterface $em;


    #[ORM\OneToOne(inversedBy: 'learning360Brand', cascade: ['persist', 'remove'])]
    private ?Brand $brand = null;


    public function getBrand(): ?brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): static
    {
        $this->brand = $brand;

        return $this;
    }
}

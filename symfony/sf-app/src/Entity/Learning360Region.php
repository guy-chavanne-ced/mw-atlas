<?php

namespace App\Entity;

use App\Entity\Igor\Region;
use App\Repository\Learning360\Learning360RegionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: Learning360RegionRepository::class)]
class Learning360Region extends Learning360Object
{
    #[ORM\OneToOne(inversedBy: 'learning360Region', cascade: ['persist', 'remove'])]
    private ?Region $region = null;


    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): static
    {
        $this->region = $region;

        return $this;
    }
}

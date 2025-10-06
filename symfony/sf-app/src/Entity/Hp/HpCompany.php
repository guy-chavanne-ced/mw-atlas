<?php

namespace App\Entity\Hp;

use App\Entity\Company;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HpCompany extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Company $company = null;

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }
}

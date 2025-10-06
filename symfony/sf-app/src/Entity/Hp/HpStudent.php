<?php

namespace App\Entity\Hp;

use App\Entity\Student;
use App\Repository\HpStudentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HpStudentRepository::class)]
class HpStudent extends HpObject
{
    #[ORM\ManyToOne(inversedBy: 'hpObjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Student $student = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $registrationToSync = false;

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getRegistrationToSync(): ?bool
    {
        return $this->registrationToSync;
    }

    public function setRegistrationToSync(?bool $RegistrationToSync): static
    {
        $this->registrationToSync = $RegistrationToSync;

        return $this;
    }
}

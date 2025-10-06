<?php

namespace App\DataFixtures;

use App\Entity\Role;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RoleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach (RoleEnum::cases() as $role) {
            $newRole = (new Role())->setCode($role->value);
            $manager->persist($newRole);
        }

        $manager->flush();
    }
}

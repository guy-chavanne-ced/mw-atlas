<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\Building;
use App\Entity\Igor\Campus;
use Monolog\Test\TestCase;

class BuildingTest extends TestCase
{
    public function testIsTrue()
    {
        $building = new Building();
        $building
            ->setIgorUid('123A')
            ->setHpRewriteName('rewriteNameHp')
            ->setIgorName('nameIgor')
            ->setCampus($campus = new Campus())
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));


        $this->assertTrue($building->getIgorUid() === '123A');
        $this->assertTrue($building->getHpRewriteName() === 'rewriteNameHp');
        $this->assertTrue($building->getCampus() === $campus);
        $this->assertTrue(
            $building->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertTrue(
            $building->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsFalse()
    {
        $building = new Building();
        $building
            ->setIgorUid('123A')
            ->setHpRewriteName('rewriteNameHp')
            ->setIgorName('nameIgor')
            ->setCampus($campus = new Campus())
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));


        $this->assertFalse($building->getIgorUid() === 'False_123A');
        $this->assertFalse($building->getHpRewriteName() === 'False_rewriteNameHp');
        $this->assertFalse($building->getCampus() === new Campus());
        $this->assertFalse(
            $building->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertFalse(
            $building->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsNew()
    {
        $building = new Building();

        $this->assertEmpty($building->getId());
        $this->assertEmpty($building->getIgorUid());
        $this->assertEmpty($building->getHpRewriteName());
        $this->assertEmpty($building->getCreatedAt());
        $this->assertEmpty($building->getUpdatedAt());
        $this->assertTrue((string)$building === 'empty Building');
    }

    public function testToString()
    {
        $building = new Building();
        $building->setIgorName('igorName');
        $this->assertTrue((string)$building === $building->getIgorName());
    }


    public function toS(): string
    {
        return 'test Brand Class';
    }
}

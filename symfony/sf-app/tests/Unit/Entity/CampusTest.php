<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\Campus;
use Monolog\Test\TestCase;

class CampusTest extends TestCase
{
    public function testIsTrue()
    {
        $campus = new Campus();
        $campus
            ->setIgorUid('123A')
            ->setIgorName('nameIgor')
            ->setHpRewriteName('rewriteNameHp')
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertTrue($campus->getIgorUid() === '123A');
        $this->assertTrue($campus->getIgorName() === 'nameIgor');
        $this->assertTrue($campus->getHpName() === 'rewriteNameHp');
        $this->assertTrue(
            $campus->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertTrue(
            $campus->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-08 09:48:34'))->getTimestamp()
        );

        $this->assertTrue((string)$campus === $campus->getHpName());
    }

    public function testIsFalse()
    {
        $campus = new Campus();
        $campus
            ->setIgorUid('123A')
            ->setIgorName('nameIgor')
            ->setHpRewriteName('shortNameHp')
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertFalse($campus->getIgorUid() === 'False_123A');
        $this->assertFalse($campus->getIgorName() === 'False_nameIgor');
        $this->assertFalse($campus->getHpName() === 'False_rewriteNameHp');
        $this->assertFalse(
            $campus->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertFalse(
            $campus->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-08 09:48:34'))->getTimestamp()
        );

        $this->assertFalse((string)$campus === 'False_toString');
    }

    public function testIsNew()
    {
        $campus = new Campus();
        $this->assertEmpty($campus->getId());
        $this->assertEmpty($campus->getIgorUid());
        $this->assertEmpty($campus->getIgorName());
        $this->assertEmpty($campus->getHpName());
        $this->assertEmpty($campus->getCreatedAt());
        $this->assertEmpty($campus->getUpdatedAt());
        $this->assertTrue((string)$campus === 'empty Campus');
    }
}
